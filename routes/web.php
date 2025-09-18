<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Controllers\JadwalPesertaController;
use App\Http\Controllers\ListPesertaController;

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
    Route::get('/profile', [PesertaController::class, 'index'])->name('profile');
    // Route::get('/pendaftaran/create', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    // Route::post('/pendaftaran', [PesertaController::class, 'store'])->name('pendaftaran.store');
    // Route::get('/pendaftaran/{uuid}/edit', [PesertaController::class, 'edit'])->name('pendaftaran.edit');
    Route::put('/pendaftaran/{uuid}', [PesertaController::class, 'update'])->name('pendaftaran.update');
    // Route::post('/pendaftaran/{uuid}', [PesertaController::class, 'destroy'])->name('pendaftaran.destroy');

    Route::put('/user/{uuid}/peserta', [UserController::class, 'update'])->name('user.update.peserta');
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
    Route::delete('/jadwal/{id}', [JadwalController::class, 'destroy'])->name('admin.jadwal.destroy');
});

// Routes user
Route::group(['middleware' => ['auth:admin']], function () {
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/{uuid}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/user/{uuid}', [UserController::class, 'update'])->name('user.update');
    Route::post('/user/{uuid}', [UserController::class, 'destroy'])->name('user.destroy');
});

// Route list peserta
Route::group(['middleware' => ['auth:admin']], function() {
    Route::get('/list-peserta/{uuid}', [ListPesertaController::class, 'index'])->name('list.peserta');
    Route::post('/jadwal/{uuid}/add-peserta', [ListPesertaController::class, 'addPeserta'])->name('jadwal.addPeserta');
    Route::get('/users/list', [ListPesertaController::class, 'getUsers'])->name('users.list');
    Route::delete('/users/{uuid}', [ListPesertaController::class, 'destroy'])->name('user.destroy');
});

// Route status User
Route::group(['middleware' => ['auth:admin']], function () {
    // Route::get('/user/status', [UserController::class, 'status'])->name('user.status');
    Route::post('/user/{uuid}/toggle-status', [UserController::class, 'toggleStatus'])->name('user.toggleStatus');
});
