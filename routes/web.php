<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// 🔹 Halaman utama diarahkan ke login jika belum login
Route::get('/', function () {
    return redirect('/login');
});

// 🔹 Halaman Login (Blade)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// 🔹 Halaman Register (Blade)
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Dashboard — tanpa middleware dulu
Route::get('/dashboard', function () {
    return view('dashboard');
});

// 🔹 Logout frontend (hapus token di localStorage lewat JS)
Route::get('/logout', function () {
    return redirect('/login');
});
