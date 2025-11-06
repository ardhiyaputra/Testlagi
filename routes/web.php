<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\StatisticController;
use App\Http\Controllers\CreatorController;
use App\Models\Event;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// home 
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

// cek database 
Route::get('/cek-event/{id}', function ($id) {
    $event = Event::find($id);
    return response()->json($event);
});

// =auth
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// creators public
Route::get('/creators', [CreatorController::class, 'index'])->name('creators.index');
Route::get('/creators/{slug}', [CreatorController::class, 'show'])->name('creators.show');

// admin
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // dashboard
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // stat
        Route::get('/statistics', [StatisticController::class, 'index'])->name('statistics');

        // crud Event
        Route::resource('events', EventController::class);

        // hide sama unhide event
        Route::post('/events/{event}/hide', [EventController::class, 'hide'])->name('events.hide');
        Route::post('/events/{event}/unhide', [EventController::class, 'unhide'])->name('events.unhide');

        // kelola tiket admin
        Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
        Route::post('/tickets/{ticket}/confirm', [TicketController::class, 'confirm'])->name('tickets.confirm');
        Route::post('/tickets/{ticket}/reject', [TicketController::class, 'reject'])->name('tickets.reject');

        // scan qr admin
        Route::get('/scan-ticket', [TicketController::class, 'adminScanPage'])->name('tickets.scan');
        Route::post('/scan-ticket/verify', [TicketController::class, 'adminVerifyScan'])->name('tickets.verify');

        // crud creator
        Route::resource('creators', CreatorController::class)->except(['show']);
        Route::post('/creators/{creator}/toggle-featured', [CreatorController::class, 'toggleFeatured'])
            ->name('creators.toggleFeatured');
    });

// user
Route::middleware(['auth'])->group(function () {

    // liat tiket user
    Route::get('/my-tickets', [TicketController::class, 'myTickets'])->name('tickets.my');

    // QR code Tiket
    Route::get('/tickets/{ticket}/qr', [TicketController::class, 'showQr'])->name('tickets.qr');

    // order tiket
    Route::post('/events/{event}/tickets', [TicketController::class, 'store'])->name('tickets.store');

    // halaman payment
    Route::get('/tickets/{ticket}/payment', [TicketController::class, 'payment'])->name('tickets.payment');

    // submit payment
    Route::post('/tickets/{ticket}/process-payment', [TicketController::class, 'processPayment'])->name('tickets.processPayment');

// follow creator
    Route::post('/creators/{creator}/toggle-follow', [CreatorController::class, 'toggleFollow'])
        ->name('creators.toggleFollow');

// cancel ticket
    Route::delete('/tickets/{ticket}/cancel', [TicketController::class, 'cancel'])
        ->name('tickets.cancel');
});


// halaman deskripsi detail event
Route::get('/events/{event}/detail', [EventController::class, 'detail'])->name('events.detail');

Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');