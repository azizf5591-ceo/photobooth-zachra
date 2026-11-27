<?php

use App\Http\Controllers\BoothController;
use Illuminate\Support\Facades\Route;

// Halaman utama booth
Route::get('/', [BoothController::class, 'index'])->name('booth.index');

// Endpoint simpan hasil foto/GIF dari frontend ke MySQL & Storage
Route::post('/api/sessions', [BoothController::class, 'storeSession'])->name('sessions.store');

// Halaman portal hasil foto (simulasi scan QR saat presentasi)
Route::get('/s/{code}', [BoothController::class, 'showPortal'])->name('portal.show');

// Endpoint simpan pengaturan studio (nama studio & QRIS)
Route::post('/api/settings', [BoothController::class, 'updateSettings'])->name('settings.update');

use App\Http\Controllers\RentalController;

Route::get('/rental', [RentalController::class, 'welcome'])->name('rental.welcome');
Route::get('/rental/booking', [RentalController::class, 'index'])->name('rental.index');
Route::post('/rental/booking', [RentalController::class, 'store'])->name('rental.store');
Route::get('/rental/receipt/{bookingCode}', [RentalController::class, 'receipt'])->name('rental.receipt');


use App\Http\Controllers\MotorRentalController;

Route::prefix('motor')->name('motor.')->group(function () {
    Route::get('/', [MotorRentalController::class, 'welcome'])->name('welcome');
    Route::get('/booking', [MotorRentalController::class, 'index'])->name('index');
    Route::post('/booking', [MotorRentalController::class, 'store'])->name('store');
    Route::get('/receipt/{invoiceCode}', [MotorRentalController::class, 'receipt'])->name('receipt');
});