<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/kegiatan', function () {
    return view('kegiatan');
});

Route::get('/kontak', function () {
    return view('kontak');
});
