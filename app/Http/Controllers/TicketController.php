<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Event;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TicketController extends Controller
{
    // ================= ADMIN =================
    public function index()
    {
        $tickets = Ticket::with(['user', 'event'])->latest()->get();
        return view('admin.tickets.index', compact('tickets'));
    }

    public function confirm(Ticket $ticket)
    {
        $ticket->update(['status' => 'confirmed']);
        
        // TODO: Kirim email notifikasi ke user bahwa tiket sudah dikonfirmasi
        // Mail::to($ticket->user->email)->send(new TicketConfirmed($ticket));
        
        return back()->with('success', 'Tiket berhasil dikonfirmasi. User dapat melihat QR Code.');
    }

    public function reject(Ticket $ticket)
    {
        // Kembalikan quota event saat tiket ditolak
        $event = $ticket->event;
        
        if ($ticket->class === 'vip') {
            $event->increment('vip_quota', $ticket->quantity);
        } else {
            $event->increment('regular_quota', $ticket->quantity);
        }
        
        $ticket->update(['status' => 'rejected']);
        
        // TODO: Kirim email notifikasi ke user bahwa tiket ditolak
        // Mail::to($ticket->user->email)->send(new TicketRejected($ticket));
        
        return back()->with('success', 'Tiket berhasil ditolak dan quota dikembalikan.');
    }

    // ================= ADMIN SCAN QR =================
    public function adminScanPage()
    {
        return view('admin.scan');
    }

    public function adminVerifyScan(Request $request)
    {
        $ticketId = $request->input('ticket_id');
        $ticket = Ticket::with(['user', 'event'])->find($ticketId);

        if (!$ticket) {
            return response()->json(['status' => 'error', 'message' => 'Ticket not found.']);
        }

        if ($ticket->status === 'rejected') {
            return response()->json(['status' => 'error', 'message' => 'This ticket has been rejected.']);
        }

        if ($ticket->status === 'pending') {
            return response()->json(['status' => 'error', 'message' => 'This ticket is still pending confirmation.']);
        }

        if ($ticket->status === 'confirmed') {
            return response()->json([
                'status' => 'success', // Changed from 'used'
                'message' => '✅ Ticket verified successfully!',
                'data' => [
                    'event' => $ticket->event->title,
                    'user' => $ticket->user->name,
                    'class' => ucfirst($ticket->class),
                    'quantity' => $ticket->quantity,
                ]
            ]);
        }

        return response()->json(['status' => 'error', 'message' => 'Invalid ticket status.']);
    }

    // ================= ENTRY SCAN QR =================
    public function entryScanPage()
    {
        return view('tickets.scan');
    }

    public function entryVerifyScan(Request $request)
    {
        $request->validate([
            'qr_data' => 'required|string'
        ]);

        try {
            $data = json_decode($request->qr_data, true);
            
            if (!$data || !isset($data['ticket_id'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'QR Code tidak valid!'
                ], 400);
            }

            $ticket = Ticket::with(['event', 'user'])->find($data['ticket_id']);

            if (!$ticket) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tiket tidak ditemukan!'
                ], 404);
            }

            if ($ticket->status === 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Tiket masih menunggu konfirmasi admin!',
                    'ticket' => $ticket
                ], 400);
            }

            if ($ticket->status === 'rejected') {
                return response()->json([
                    'success' => false,
                    'message' => 'Tiket telah ditolak oleh admin!',
                    'ticket' => $ticket
                ], 400);
            }

            if ($ticket->status !== 'confirmed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Tiket belum dikonfirmasi!',
                    'ticket' => $ticket
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => '✅ Tiket Valid! Silakan masuk.',
                'ticket' => $ticket
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // ================= USER =================
    public function myTickets()
    {
        $tickets = auth()->user()
            ->tickets()
            ->with('event')
            ->latest()
            ->get();

        return view('tickets.my', compact('tickets'));
    }

    // Show QR Code untuk tiket (per quantity)
    public function showQr(Ticket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }

        if ($ticket->status !== 'confirmed') {
            return back()->with('error', 'QR Code hanya tersedia untuk tiket yang sudah dikonfirmasi oleh admin.');
        }

        $qrCodes = $ticket->qr_data; // array of QR data per quantity

        return view('tickets.qr', compact('ticket', 'qrCodes'));
    }

    // ================= BOOK =================
    public function store(Request $request, Event $event)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'payment_method' => 'required|in:Kartu Kredit/Debit,Virtual Account,QRIS/E-Wallet',
            'regular_quantity' => 'nullable|integer|min:0|max:' . $event->regular_quota,
            'vip_quantity' => 'nullable|integer|min:0|max:' . $event->vip_quota,
        ]);

        $regularQty = $request->regular_quantity ?? 0;
        $vipQty = $request->vip_quantity ?? 0;
        $totalQuantity = $regularQty + $vipQty;

        if ($totalQuantity <= 0) {
            return back()->withErrors(['error' => 'Minimal pesan 1 tiket.']);
        }

        if ($regularQty > $event->regular_quota || $vipQty > $event->vip_quota) {
            return back()->withErrors(['error' => 'Kuota tiket tidak mencukupi.']);
        }

        $createdTickets = [];

        if ($regularQty > 0) {
            $regularTicket = $event->tickets()->create([
                'user_id' => auth()->id(),
                'class' => 'reguler', // ⚠️ Note: Seharusnya 'regular' (sesuai saran migration)
                'quantity' => $regularQty,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
            ]);
            $event->decrement('regular_quota', $regularQty);
            $createdTickets[] = $regularTicket;
        }

        if ($vipQty > 0) {
            $vipTicket = $event->tickets()->create([
                'user_id' => auth()->id(),
                'class' => 'vip',
                'quantity' => $vipQty,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
            ]);
            $event->decrement('vip_quota', $vipQty);
            $createdTickets[] = $vipTicket;
        }

        $firstTicket = $createdTickets[0];
        session(['payment_tickets' => collect($createdTickets)->pluck('id')->toArray()]);

        return redirect()->route('tickets.payment', $firstTicket->id)
                        ->with('success', 'Pemesanan berhasil! Silakan lakukan pembayaran.');
    }

    // ================= PAYMENT =================
    public function payment(Ticket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }

        $paymentTicketIds = session('payment_tickets', [$ticket->id]);
        $allTickets = Ticket::with('event')
                           ->whereIn('id', $paymentTicketIds)
                           ->where('user_id', auth()->id())
                           ->get();

        $totalPrice = $allTickets->sum(function ($t) {
            $price = $t->class === 'vip' ? $t->event->vip_price : $t->event->regular_price;
            return $price * $t->quantity;
        });

        return view('tickets.payment', compact('ticket', 'allTickets', 'totalPrice'));
    }

    public function processPayment(Request $request, Ticket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }

        // ✅ FIX: Tetap pending, tunggu konfirmasi admin
        // Status akan diubah menjadi 'confirmed' oleh admin di method confirm()
        
        $paymentTicketIds = session('payment_tickets', [$ticket->id]);
        $allTickets = Ticket::whereIn('id', $paymentTicketIds)
                           ->where('user_id', auth()->id())
                           ->get();

        // Update semua ticket yang dibeli ke status pending (tetap pending)
        foreach ($allTickets as $t) {
            $t->update(['status' => 'pending']);
        }

        // Clear session
        session()->forget('payment_tickets');

        // TODO: Kirim email ke admin untuk notifikasi ada pemesanan baru
        // Mail::to(config('mail.admin_email'))->send(new NewTicketOrder($allTickets));

        return redirect()->route('tickets.my')
            ->with('success', 'Pembayaran berhasil disubmit. Menunggu konfirmasi dari admin.');
    }

    // ================= BONUS: CANCEL TICKET =================
    public function cancel(Ticket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }

        // Hanya bisa cancel kalau masih pending
        if ($ticket->status !== 'pending') {
            return back()->with('error', 'Hanya tiket dengan status pending yang bisa dibatalkan.');
        }

        // Kembalikan quota
        $event = $ticket->event;
        if ($ticket->class === 'vip') {
            $event->increment('vip_quota', $ticket->quantity);
        } else {
            $event->increment('regular_quota', $ticket->quantity);
        }

        // Hapus tiket
        $ticket->delete();

        return back()->with('success', 'Tiket berhasil dibatalkan dan quota dikembalikan.');
    }
}