<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\PegawaiLoginController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PegawaiAkunController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;

// Redirect default
Route::get('/', function () {
    return view('pegawai.landing');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// ================= Admin Login =================

Route::get('/admin/login', [AdminLoginController::class,'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class,'login'])->name('admin.login.process');
Route::post('/admin/logout', [AdminLoginController::class,'logout'])->name('admin.logout');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('admin/users', UserController::class, ['as' => 'admin']);
});


// ================= Pegawai Login =================
Route::get('/pegawai/login', [PegawaiLoginController::class,'showLoginForm'])->name('pegawai.login');
Route::post('/pegawai/login', [PegawaiLoginController::class,'login'])->name('pegawai.login.process');
Route::post('/pegawai/logout', [PegawaiLoginController::class,'logout'])->name('pegawai.logout');

Route::middleware('auth:pegawai')->group(function(){
    Route::get('/pegawai/dashboard', function() {
        return view('pegawai.dashboard');
    })->name('pegawai.dashboard');
});

// ================= CRUD Pegawai =================
Route::middleware('auth')->group(function(){
    Route::get('/pegawai', [PegawaiController::class,'index'])->name('pegawai.index');
    Route::get('/pegawai/create', [PegawaiController::class,'create'])->name('pegawai.create');
    Route::post('/pegawai/store', [PegawaiController::class,'store'])->name('pegawai.store');
     Route::get('/pegawai/{id}/edit', [PegawaiController::class,'edit'])->name('pegawai.edit');
    Route::put('/pegawai/{id}', [PegawaiController::class,'update'])->name('pegawai.update');
    Route::delete('/pegawai/{id}', [PegawaiController::class,'destroy'])->name('pegawai.destroy');
});

Route::middleware('auth')->group(function() {
    Route::get('/pegawai/akun', [PegawaiAkunController::class,'index'])->name('pegawai.akun.index');
    Route::get('/pegawai/akun/create', [PegawaiAkunController::class,'create'])->name('pegawai.akun.create');
    Route::post('/pegawai/akun', [PegawaiAkunController::class,'store'])->name('pegawai.akun.store');
    Route::get('/pegawai/akun/{id}', [PegawaiAkunController::class,'show'])->name('pegawai.akun.show');
    Route::get('/pegawai/akun/{id}/edit', [PegawaiAkunController::class,'edit'])->name('pegawai.akun.edit');
    Route::put('/pegawai/akun/{id}', [PegawaiAkunController::class,'update'])->name('pegawai.akun.update');
    Route::delete('/pegawai/akun/{id}', [PegawaiAkunController::class,'destroy'])->name('pegawai.akun.destroy');
});
