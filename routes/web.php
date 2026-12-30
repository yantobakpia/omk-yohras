<?php

use App\Http\Controllers\PublicController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::controller(PublicController::class)->group(function (): void {
    Route::get('/', 'home')->name('beranda');

    Route::get('/berita', 'newsIndex')->name('berita.index');
    Route::get('/berita/{slug}', 'newsShow')->name('berita.show');

    Route::get('/agenda', 'eventsIndex')->name('agenda.index');
    Route::get('/agenda/{slug}', 'eventShow')->name('agenda.show');
    Route::get('/agenda/{slug}/unduh.ics', 'eventIcs')->name('agenda.ics');

    Route::get('/pengumuman', 'announcementsIndex')->name('pengumuman.index');
    Route::get('/dokumentasi', 'galleriesIndex')->name('dokumentasi.index');
    Route::get('/tentang', 'about')->name('tentang');

    Route::get('/evaluasi', 'evaluationForm')->name('public.evaluation');
    Route::post('/evaluasi', 'evaluationStore')
        ->middleware('throttle:5,1')
        ->name('public.evaluation.store');

    Route::get('/cari', 'suggest')
        ->middleware('throttle:60,1')
        ->name('pencarian.suggest');
});

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
