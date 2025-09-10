<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\JadwalPesertaController;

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

// Pendaftaran routes peserta (web guard)
Route::middleware('auth:web')->group(function () {
    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran');
    // Route::get('/pendaftaran/create', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
    Route::get('/pendaftaran/{uuid}/edit', [PendaftaranController::class, 'edit'])->name('pendaftaran.edit');
    Route::put('/pendaftaran/{uuid}', [PendaftaranController::class, 'update'])->name('pendaftaran.update');
    Route::post('/pendaftaran/{uuid}', [PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');
});

// Admin routes (admin guard)
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin-pendaftaran', [AdminController::class, 'index'])->name('admin.pendaftaran');
    Route::get('/admin-pendaftaran/{uuid}/edit', [AdminController::class, 'edit'])->name('admin.pendaftaran.edit');
    Route::put('/admin-pendaftaran/{uuid}', [AdminController::class, 'update'])->name('admin.pendaftaran.update');
    Route::post('/admin-pendaftaran/{uuid}', [AdminController::class, 'destroy'])->name('admin.pendaftaran.destroy');
});

// Jadwal routes (available to both guards) peserta
Route::group(['middleware' => ['auth:web']], function () {
    Route::get('/jadwal-peserta', [JadwalPesertaController::class, 'index'])->name('jadwal.peserta');
});

// Jadwal routes (available to both guards) admin
Route::group(['middleware' => ['auth:admin']], function () {
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.admin');
    Route::post('/jadwal', [JadwalController::class, 'store'])->name('admin.jadwal.store');
    Route::get('/jadwal/{id}/edit', [JadwalController::class, 'edit'])->name('admin.jadwal.edit');
    Route::put('/jadwal/{id}', [JadwalController::class, 'update'])->name('admin.jadwal.update');
    Route::post('/jadwal/{id}', [JadwalController::class, 'destroy'])->name('admin.jadwal.destroy');
});
