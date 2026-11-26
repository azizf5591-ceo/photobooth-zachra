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