<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PendaftaranController;

// guest routes
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
    return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
});

// authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

//     Route::get('/admin-pendaftaran', function () {
//     return view('admin.pendaftaran');
// })->name('admin.pendaftaran');

});

// Pendaftaran routes peserta
Route::middleware('auth')->group(function () {
    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran');
    Route::get('/pendaftaran/create', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
    Route::get('/pendaftaran/{uuid}/edit', [PendaftaranController::class, 'edit'])->name('pendaftaran.edit');
    Route::put('/pendaftaran/{uuid}', [PendaftaranController::class, 'update'])->name('pendaftaran.update');
    Route::post('/pendaftaran/{uuid}', [PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');
});

// Admin routes
// Route::middleware(['auth', 'role:admin'])->group(function () {
Route::middleware('auth')->group(function () {
    Route::get('/admin-pendaftaran', [AdminController::class, 'index'])->name('admin.pendaftaran');
});

// Kalender routes
Route::middleware('auth')->group(function () {
    Route::get('/kalender', function () {
    return view('peserta.jadwal');
})->name('kalender');
});
