<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Controllers\JadwalPesertaController;

// guest routes
Route::middleware([RedirectIfAuthenticated::class])->group(function () {
    Route::get('/', function () {
        return view('auth.login');
    });

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
});

// authenticated routes
Route::middleware('auth:web')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});

// admin logout
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin-logout', [AuthController::class, 'logout'])->name('admin.logout');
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
    Route::post('/admin-pendaftaran', [AdminController::class, 'store'])->name('admin.pendaftaran.store');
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

// Routes user
Route::group(['middleware' => ['auth:admin']], function () {
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
    Route::post('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
});
