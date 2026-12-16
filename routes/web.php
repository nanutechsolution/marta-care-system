<?php

use App\Http\Controllers\PublicSiteController;
use App\Models\Village;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home']);
Route::get('/profil', [PublicSiteController::class, 'profil']);
Route::get('/program', [PublicSiteController::class, 'programs']);
Route::get('/kegiatan', [PublicSiteController::class, 'activities']);
Route::get('/berita', [PublicSiteController::class, 'news']);
Route::get('/berita/{slug}', [PublicSiteController::class, 'newsShow']);
Route::post('/berita/langganan', [PublicSiteController::class, 'subscribeNewsletter'])->middleware('throttle:5,1')->name('berita.langganan');
Route::get('/berita/langganan/konfirmasi/{token}', [PublicSiteController::class, 'confirmSubscription'])->name('berita.langganan.konfirmasi');
Route::get('/berita/langganan/berhenti/{token}', [PublicSiteController::class, 'unsubscribeNewsletter'])->name('berita.langganan.berhenti');
Route::get('/transparansi', [PublicSiteController::class, 'transparency']);
Route::get('/galeri', [PublicSiteController::class, 'gallery']);
Route::get('/cari', [PublicSiteController::class, 'search']);
Route::get('/kontak', [PublicSiteController::class, 'contact']);
Route::get('/halaman/{slug}', [PublicSiteController::class, 'page']);

// Halaman lapangan PWA (petugas). Shell statis + IndexedDB; data hanya lewat API /api/pwa.
Route::get('/lapangan', function () {
    return view('pwa.lapangan', [
        'villages' => Village::query()->orderBy('name')->get(),
    ]);
});
