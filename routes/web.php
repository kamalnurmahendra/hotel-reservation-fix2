<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\PaymentController;

// Language switching route
Route::get('/language/{language}', [LanguageController::class, 'switchLanguage'])->name('language.switch');

// Public routes with language middleware
Route::middleware(['language'])->group(function () {
    Route::get('/', [HotelController::class, 'index'])->name('home');
    Route::get('/rooms', [HotelController::class, 'rooms'])->name('rooms');
    Route::get('/room/{id}', [HotelController::class, 'roomDetail'])->name('room.detail');
    Route::get('/about', [HotelController::class, 'about'])->name('about');
    Route::get('/contact', [HotelController::class, 'contact'])->name('contact');

    // Handle contact form submission
    Route::post('/contact', function () {
        // For now, just redirect back with success message
        // In real app, you would process the form here
        return redirect()->route('contact')->with('success', 'Thank you for your message! We will contact you soon.');
    })->name('contact.submit');

    // Blog routes
    Route::get('/blog', [HotelController::class, 'blog'])->name('blog');
    Route::get('/blog/{blog}', [HotelController::class, 'blogDetail'])->name('blog.detail');

    // Reservation routes
    Route::prefix('reservation')->group(function () {
        Route::get('/check-availability', [ReservationController::class, 'checkAvailability'])
            ->name('availability.check');
        Route::get('/create/{room}', [ReservationController::class, 'create'])
            ->name('reservation.create');
        Route::post('/store', [ReservationController::class, 'store'])
            ->name('reservation.store');
        Route::get('/confirmation/{id}', [ReservationController::class, 'confirmation'])
            ->name('reservation.confirmation');
        Route::post('/confirm/{id}', [ReservationController::class, 'confirmReservation'])
            ->name('reservation.confirm');
    });

    // Auth routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Authenticated routes
    Route::middleware(['auth'])->group(function () {
        Route::get('/my-reservations', [ReservationController::class, 'myReservations'])
            ->name('reservations.my');

        // Check-out routes (accessible to customers for viewing)
        Route::middleware(['customer'])->prefix('customer')->group(function () {
            Route::get('/reservation/checkout/{id}', [ReservationController::class, 'checkOutForm'])
                ->name('reservation.checkout.form');
        });
    });

    // Customer middleware routes
    Route::middleware(['customer'])->prefix('customer')->group(function () {
        Route::get('/reservation/checkin/{id}', [ReservationController::class, 'getCheckInLink'])
            ->name('reservation.checkin.link');
        Route::get('/payment/checkin/{id}', [PaymentController::class, 'showPaymentForm'])
            ->name('payment.checkin');
        Route::post('/payment/process/{id}', [PaymentController::class, 'processPayment'])
            ->name('payment.process');
        Route::get('/pending-payments', [ReservationController::class, 'pendingPayments'])
            ->name('pending.payments');
    });

    // Admin routes
    Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/rooms', [AdminController::class, 'rooms'])->name('admin.rooms');
        Route::get('/rooms/create', [AdminController::class, 'createRoom'])->name('admin.rooms.create');
        Route::post('/rooms', [AdminController::class, 'storeRoom'])->name('admin.rooms.store');
        Route::get('/rooms/{id}/edit', [AdminController::class, 'editRoom'])->name('admin.rooms.edit');
        Route::put('/rooms/{id}', [AdminController::class, 'updateRoom'])->name('admin.rooms.update');
        Route::delete('/rooms/{id}', [AdminController::class, 'deleteRoom'])->name('admin.rooms.delete');
        Route::get('/reservations', [AdminController::class, 'reservations'])->name('admin.reservations');
        Route::get('/reservations/create', [AdminController::class, 'createReservation'])->name('admin.reservations.create');
        Route::post('/reservations', [AdminController::class, 'storeReservation'])->name('admin.reservations.store');
        Route::get('/reservations/{id}/edit', [AdminController::class, 'editReservation'])->name('admin.reservations.edit');
        Route::put('/reservations/{id}', [AdminController::class, 'updateReservation'])->name('admin.reservations.update');
        Route::delete('/reservations/{id}', [AdminController::class, 'deleteReservation'])->name('admin.reservations.delete');

        // Customers
        Route::get('/customers', [AdminController::class, 'customers'])->name('admin.customers.index');
        Route::get('/customers/create', [AdminController::class, 'createCustomer'])->name('admin.customers.create');
        Route::post('/customers', [AdminController::class, 'storeCustomer'])->name('admin.customers.store');
        Route::get('/customers/{id}/edit', [AdminController::class, 'editCustomer'])->name('admin.customers.edit');
        Route::put('/customers/{id}', [AdminController::class, 'updateCustomer'])->name('admin.customers.update');
        Route::delete('/customers/{id}', [AdminController::class, 'deleteCustomer'])->name('admin.customers.delete');

        // Payment and Check-in management
        Route::get('/payments/history', [PaymentController::class, 'paymentHistory'])->name('admin.payments.history');
        Route::get('/checkins/today', [PaymentController::class, 'todayCheckIns'])->name('admin.checkins.today');
        Route::get('/payment/checkin/{id}', [PaymentController::class, 'showPaymentForm'])->name('admin.payment.checkin');
        Route::post('/payment/process/{id}', [PaymentController::class, 'processPayment'])->name('admin.payment.process');

        // Check-out management
        Route::get('/checkout/form/{id}', [ReservationController::class, 'checkOutForm'])->name('admin.checkout.form');
        Route::post('/checkout/process/{id}', [ReservationController::class, 'processCheckOut'])->name('admin.checkout.process');
        Route::get('/checkout/quick/{id}', [ReservationController::class, 'quickCheckOut'])->name('admin.checkout.quick');
        Route::get('/billing/summary/{id}', [ReservationController::class, 'billingSummary'])->name('admin.billing.summary');
    });
});