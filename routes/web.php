
<?php

use Illuminate\Support\Facades\Route;

// HOME
Route::view('/', 'home')->name('home');

// ABOUT BUKU
Route::view('/about-buku', 'about-buku')
    ->name('about-buku');

// JELAJAHI RIMBA
Route::view('/jelajahi-rimba', 'jelajahi-rimba')
    ->name('jelajahi-rimba');

// GUIDE AR
Route::view('/guide', 'guide')
    ->name('guide');

