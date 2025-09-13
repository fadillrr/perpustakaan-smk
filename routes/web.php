<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Member\DashboardController;
use App\Http\Controllers\Member\BookController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Rute "Penjaga Gerbang" setelah login
Route::get('/home', function () {
    $user = Auth::user();
    if ($user->role === 'admin') {
        return redirect('/admin');
    } else {
        return redirect('/dashboard');
    }
})->middleware('auth');


// --- AREA KHUSUS ANGGOTA ---
Route::middleware(['auth', 'anggota'])->group(function () {
    // Dashboard Anggota
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('member.dashboard');
    // Katalog Buku Anggota
    Route::get('/books', [BookController::class, 'index'])->name('member.books.index');
});


// --- RUTE BAWAAN BREEZE UNTUK PROFIL ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// File ini berisi rute login, register, logout, dll. dari Breeze
require __DIR__.'/auth.php';