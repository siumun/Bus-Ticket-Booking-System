<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SeatController;
use App\Http\Controllers\BookingController;

Auth::routes();
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});



Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('about');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/contact', function () {
    return view('contact');
    })->name('contact');
});

// =======================
//  PASSENGER SIDE
// =======================
Route::middleware(['auth'])->group(function () {

    // PASSENGER SIDE (LOGIN REQUIRED)
    Route::get('/search', [BookingController::class, 'searchBus']);
    Route::get('/selectBus', [BookingController::class, 'selectBus']);
    Route::get('/showSeat/{tripId}', [BookingController::class, 'showSeat']);
    Route::post('/confirmSeat', [BookingController::class, 'confirmSeat']);
    Route::get('/confirmInfo', [BookingController::class, 'confirmPassengerInfo']);
    Route::post('/confirmInfo', [BookingController::class, 'storePassengerInfo']);

    Route::get('/viewBooking', [BookingController::class, 'viewBooking']);
    Route::post('/cancelBooking/{bookingId}', [BookingController::class, 'cancelBooking']);

    Route::get('/profile', [HomeController::class, 'profile']);
    Route::post('/profile', [HomeController::class, 'updateProfile'])->name('profile.update');

    Route::get('/success', function () {
    return view('passenger.success');
});
});
// =======================
// COMPANY SIDE 
// =======================
Route::middleware(['auth', 'role:company'])->group(function () {

    Route::resource('company/bus', BusController::class)
        ->names('company.bus');

    Route::resource('company/route', RouteController::class)
        ->names('company.route');

    Route::resource('company/trip', TripController::class)
        ->names('company.trip');

    Route::get('company/trip/manage', [TripController::class, 'manage'])->name('company.trip.manage');


    Route::get('company/profile', [CompanyController::class, 'profile'])
        ->name('company.profile');

    Route::post('company/profile/update', [CompanyController::class, 'updateProfile'])
        ->name('company.profile.update');
    
    Route::get('/company/trip/{id}/seats', [SeatController::class, 'getSeats']);
    
});
