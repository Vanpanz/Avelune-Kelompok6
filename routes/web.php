<?php

use App\Http\Controllers\AdminRoomController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RootController;

Route::get('/', [RootController::class, 'index'])->name('home');

Route::get('/login', [RootController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.store');

Route::view('/register', 'register')->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:5,1')
    ->name('register.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])
    ->middleware('throttle:10,1')
    ->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])
    ->middleware('throttle:10,1')
    ->name('google.callback');

use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/amenities', 'amenities')->name('amenities');

Route::view('/accommodation', 'accomodation')->name('accommodation');

Route::view('/about-us', 'User.about')->name('about-us');

Route::view('/reservation', 'reservation')
    ->middleware('auth')
    ->name('reservation');

Route::post('/reservation', [ReservationController::class, 'store'])
    ->middleware('auth')
    ->name('reservation.store');

Route::patch('/profiles/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])
    ->middleware('auth')
    ->name('reservation.cancel');

Route::get('/profiles', [UserController::class, 'profiles'])
    ->middleware('auth')
    ->name('profiles');

Route::get('/amenities/{name}', function ($name) {
    return view('amenities-detail');
});

Route::prefix('admin')
    ->name('admin.')
    ->controller(AdminController::class)
    ->middleware(['auth', 'can:access-admin'])
    ->group(function () {
        Route::get('/bookings', 'bookings')->name('bookings');
        Route::get('/available-room', 'availableRooms')->name('available-room');
        Route::get('/cancelled-room', 'cancelledRooms')->name('cancelled-room');

        Route::get('/bookings/{reservation}', 'showBooking')->name('bookings.show');
        Route::get('/bookings/{reservation}/edit', 'editBooking')->name('bookings.edit');
        Route::put('/bookings/{reservation}', 'updateBooking')->name('bookings.update');
        Route::delete('/bookings/{reservation}', 'deleteBooking')->name('bookings.destroy');

        Route::resource('rooms', AdminRoomController::class)->except(['index']);
    });
