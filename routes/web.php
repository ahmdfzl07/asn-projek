<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\PegawaiLoginController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PegawaiAkunController;

// Redirect default
Route::get('/', function () {
    return redirect()->route('admin.login');
});

// ================= Admin Login =================
Route::get('/admin/login', [AdminLoginController::class,'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class,'login'])->name('admin.login.process');
Route::post('/admin/logout', [AdminLoginController::class,'logout'])->name('admin.logout');

Route::middleware('auth')->group(function(){
    Route::get('/dashboard', function(){ return view('dashboard'); })->name('dashboard');
});

Route::middleware('auth')->group(function(){
    Route::get('/pegawai/akun/create', [PegawaiController::class, 'createAkun'])->name('pegawai.akun.create');
    Route::post('/pegawai/akun/store', [PegawaiController::class, 'storeAkun'])->name('pegawai.akun.store');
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
});

Route::middleware('auth')->group(function() {
    Route::get('/pegawai/akun', [PegawaiAkunController::class,'index'])->name('pegawai.akun.index');
    Route::get('/pegawai/akun/create', [PegawaiAkunController::class,'create'])->name('pegawai.akun.create');
    Route::post('/pegawai/akun', [PegawaiAkunController::class,'store'])->name('pegawai.akun.store');
});
