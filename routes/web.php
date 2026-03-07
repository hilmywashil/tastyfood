<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/tentang', 'pages.tentang')->name('tentang');
Route::view('/berita', 'pages.berita')->name('berita');
Route::view('/berita/apa-saja-makanan-khas-nusantara', 'pages.details.berita-detail')->name('berita.show');

Route::view('/galeri', 'pages.galeri')->name('galeri');
Route::view('/kontak', 'pages.kontak')->name('kontak');
