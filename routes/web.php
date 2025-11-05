<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\StatisticController;
use App\Http\Controllers\CreatorController; // ✅ TAMBAHAN
use App\Models\Event;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ================= HOME =================
Route::get('/', function () {
    $featuredEvents = Event::where('is_hidden', false)
        ->where('category', 'featured')
        ->latest()
        ->get();

    $upcomingEvents = Event::where('is_hidden', false)
        ->where('category', 'upcoming')
        ->latest()
        ->get();

    return view('home', compact('featuredEvents', 'upcomingEvents'));
})->name('home');

// ================= CEK DATABASE (SEMENTARA) =================
Route::get('/cek-event/{id}', function ($id) {
    $event = Event::find($id);
    return response()->json($event);
});

// ================= AUTH =================
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= CREATORS (PUBLIC) ================= ✅ TAMBAHAN
Route::get('/creators', [CreatorController::class, 'index'])->name('creators.index');
Route::get('/creators/{slug}', [CreatorController::class, 'show'])->name('creators.show');

// ================= ADMIN =================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Statistik
        Route::get('/statistics', [StatisticController::class, 'index'])->name('statistics');

        // CRUD Event
        Route::resource('events', EventController::class);

        // Hide / Unhide Event
        Route::post('/events/{event}/hide', [EventController::class, 'hide'])->name('events.hide');
        Route::post('/events/{event}/unhide', [EventController::class, 'unhide'])->name('events.unhide');

        // Kelola tiket (admin)
        Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
        Route::post('/tickets/{ticket}/confirm', [TicketController::class, 'confirm'])->name('tickets.confirm');
        Route::post('/tickets/{ticket}/reject', [TicketController::class, 'reject'])->name('tickets.reject');

        // ✅ Scan QR Code (Panitia/Admin)
        Route::get('/scan-ticket', [TicketController::class, 'adminScanPage'])->name('tickets.scan');
        Route::post('/scan-ticket/verify', [TicketController::class, 'adminVerifyScan'])->name('tickets.verify');

        // ================= CRUD CREATORS ================= ✅ TAMBAHAN
        Route::resource('creators', CreatorController::class)->except(['show']);
        Route::post('/creators/{creator}/toggle-featured', [CreatorController::class, 'toggleFeatured'])
            ->name('creators.toggleFeatured');
    });

// ================= USER =================
Route::middleware(['auth'])->group(function () {

    // Lihat tiket user
    Route::get('/my-tickets', [TicketController::class, 'myTickets'])->name('tickets.my');

    // QR Code Tiket
    Route::get('/tickets/{ticket}/qr', [TicketController::class, 'showQr'])->name('tickets.qr');

    // Order tiket
    Route::post('/events/{event}/tickets', [TicketController::class, 'store'])->name('tickets.store');

    // Halaman payment
    Route::get('/tickets/{ticket}/payment', [TicketController::class, 'payment'])->name('tickets.payment');

    // Submit payment
    Route::post('/tickets/{ticket}/process-payment', [TicketController::class, 'processPayment'])->name('tickets.processPayment');

    // ================= FOLLOW CREATOR ================= ✅ TAMBAHAN
    Route::post('/creators/{creator}/toggle-follow', [CreatorController::class, 'toggleFollow'])
        ->name('creators.toggleFollow');

    // ================= CANCEL TICKET (BONUS) ================= ✅ TAMBAHAN
    Route::delete('/tickets/{ticket}/cancel', [TicketController::class, 'cancel'])
        ->name('tickets.cancel');
});

// ================= EVENT DETAIL =================
// Halaman deskripsi detail event
Route::get('/events/{event}/detail', [EventController::class, 'detail'])->name('events.detail');

// Halaman order tiket
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');