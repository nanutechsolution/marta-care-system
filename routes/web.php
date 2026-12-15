<?php

use App\Models\Village;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Halaman lapangan PWA (petugas). Shell statis + IndexedDB; data hanya lewat API /api/pwa.
Route::get('/lapangan', function () {
    return view('pwa.lapangan', [
        'villages' => Village::query()->orderBy('name')->get(),
    ]);
});
