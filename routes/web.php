<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\CongregationProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DevotionController;
use App\Http\Controllers\SidiMemberController;
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/berita', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/berita/{id}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');
Route::get('/galeri/{gallery}', [GalleryController::class, 'show'])->name('galleries.show');

Route::get('/sejarah', [CongregationProfileController::class, 'sejarah'])->name('congregation.sejarah');
Route::get('/visi-misi', [CongregationProfileController::class, 'visiMisi'])->name('congregation.visi-misi');
Route::get('/struktur-majelis', [CongregationProfileController::class, 'strukturMajelis'])->name('congregation.struktur-majelis');
Route::get('/info-lahai-roi', [CongregationProfileController::class, 'infoLahaiRoi'])->name('congregation.info-lahai-roi');
Route::get('/info-irene', [CongregationProfileController::class, 'infoIrene'])->name('congregation.info-irene');
Route::get('/tentang-jemaat', [CongregationProfileController::class, 'tentangJemaat'])->name('congregation.tentang-jemaat');
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');

// Routes untuk Renungan Harian
Route::get('/renungan', [DevotionController::class, 'index'])->name('devotions.index');
Route::get('/renungan/{id}', [DevotionController::class, 'show'])->name('devotions.show');;
// Route::get('/renungan/hari-ini', [DevotionController::class, 'today'])->name('devotions.today');
// Route::get('/renungan/{id}', [DevotionController::class, 'show'])->name('devotions.show');
// Route::get('/renungan/tanggal/{date}', [DevotionController::class, 'showByDate'])->name('devotions.by-date');
// Route::get('/renungan/bulan/{year}/{month}', [DevotionController::class, 'byMonth'])->name('devotions.by-month');

// Route baru untuk Anggota Sidi
Route::get('/anggota-sidi', [SidiMemberController::class, 'index'])->name('sidimembers.index');
Route::get('/anggota-sidi/{id}', [SidiMemberController::class, 'show'])->name('sidimembers.show');
