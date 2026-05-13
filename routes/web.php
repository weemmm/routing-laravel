<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return 'Ini adalah halaman about';
});

// POSTEST
// 3 route mengembalikan string biasa.

Route::get('/informasi', function () {
    return 'Ini adalah halaman pusat informasi akademik mahasiswa.';
});

Route::get('/kontak', function () {
    return 'Silakan hubungi layanan administrasi fakultas melalui halaman ini.';
});

Route::get('/fasilitas', function () {
    return 'Berikut adalah daftar fasilitas laboratorium komputasi yang tersedia.';
});

// 2 route mengembalikan string dengan parameter.
Route::get('/mahasiswa/{nim}', function ($nim) {
    return "Menampilkan data profil terperinci untuk mahasiswa dengan Nomor Induk Mahasiswa (NIM): " . $nim;
});

Route::get('/mata-kuliah/{kode}/kelas/{grup}', function ($kode, $grup) {
    return "Anda sedang mengakses jadwal untuk mata kuliah dengan kode {$kode} pada kelas {$grup}.";
});