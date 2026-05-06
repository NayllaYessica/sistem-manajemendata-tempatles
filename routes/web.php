<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman home/welcome
Route::get('/', function () {
    return view('welcome');
});

// ========== DASHBOARD UNTUK 3 ROLE ==========
Route::middleware(['auth'])->group(function () {

    // Dashboard default setelah login (sementara)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth'])->name('dashboard');
    
    // Dashboard Admin (hanya role admin)
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard')->middleware('role:admin');
    
    // Dashboard Tutor (hanya role tutor)
    Route::get('/tutor/dashboard', function () {
        return view('tutor.dashboard');
    })->name('tutor.dashboard')->middleware('role:tutor');
    
    // Dashboard Member (hanya role member)
    Route::get('/member/dashboard', function () {
        return view('member.dashboard');
    })->name('member.dashboard')->middleware('role:member');
    
    // Profile routes (semua role bisa akses)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route auth bawaan Breeze (login, register, logout)
require __DIR__.'/auth.php';