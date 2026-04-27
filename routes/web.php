<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');


Route::view('/login', 'Login')->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.submit');
Route::post('/login/social', [UserController::class, 'socialLogin'])->name('login.social');
Route::view('/signup', 'Registration')->name('signup');
Route::post('/signup', [UserController::class, 'storeUser'])->name('register.storeUser');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

/*-------------------------folder.file.blade.php-------------------------*/
Route::view('/dashboard', 'screens.Dashboard')->name('Dashboard');
/*Vehicles*/
Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles');
Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
Route::delete('/vehicles/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');

Route::view('/bookings', 'screens.Bookings')->name('bookings');
Route::get('/customers', [UserController::class, 'getCustomers'])->name('customers');
Route::view('/payments', 'screens.Payments')->name('payments');
Route::view('/reports', 'screens.Reports')->name('reports');