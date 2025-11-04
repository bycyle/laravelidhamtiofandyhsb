<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/mahasiswa', function () {
    return view('mahasiswa');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/produk', function () {
    return view('produk');
});

Route::get('/produk/tambah', function () {
    return view('tambah-produk');
});

Route::get('/profile', function () {
    $nama = 'Idham Tiofandy Hasibuan';
    // return view('profile', compact('nama'));
    return view('profile')->with('nama', $nama);
});
