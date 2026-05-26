<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda'); // Memanggil file beranda.blade.php
})->name('beranda');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/visi-misi', function () {
    return view('visimisi');
})->name('visimisi');

Route::get('/realisasi', function () {
    return view('realisasi');
})->name('realisasi');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

// Rute Register
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Perhatikan bagian view('auth.login') menggunakan tanda titik (.)
Route::get('/login', function () {
    return view('auth.login'); 
})->name('login');

Route::post('/login', function () {
    return redirect()->route('beranda');
});