<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PendidikanController;
use App\Http\Controllers\ProfilController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita/{slug}', [HomeController::class, 'detailPost'])->name('post.detail');

Route::redirect('/admin', '/admin/content');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/content', [\App\Http\Controllers\AdminContentController::class, 'index'])->name('content.index');
    Route::get('/content/create', [\App\Http\Controllers\AdminContentController::class, 'create'])->name('content.create');
    Route::post('/content', [\App\Http\Controllers\AdminContentController::class, 'store'])->name('content.store');
    Route::get('/content/{post}/edit', [\App\Http\Controllers\AdminContentController::class, 'edit'])->name('content.edit');
    Route::put('/content/{post}', [\App\Http\Controllers\AdminContentController::class, 'update'])->name('content.update');
    Route::delete('/content/{post}', [\App\Http\Controllers\AdminContentController::class, 'destroy'])->name('content.destroy');
});

Route::get('/profil', function () {
    return view('pages.profil');
})->name('profil');
Route::prefix('profil')->group(function () {
    Route::get('/visi-misi', [ProfilController::class, 'visiMisi'])->name('profil.visi-misi');
    Route::get('/sejarah', [ProfilController::class, 'sejarah'])->name('profil.sejarah');
    Route::get('/nasab', [ProfilController::class, 'nasab'])->name('profil.nasab');
    Route::get('/sanad-keilmuan', [ProfilController::class, 'sanad'])->name('profil.sanad');
});

Route::get('/psb', [HomeController::class, 'psbPage'])->name('psb');
// Example of a properly named route
Route::get('/pendidikan', [PendidikanController::class, 'index'])->name('pendidikan');

Route::get('/keislaman', function () {
    return view('pages.keislaman');
})->name('keislaman');

Route::get('/rubrik', function () {
    return view('pages.rubrik');
})->name('rubrik');

Route::get('/pengasuh', function () {
    return view('pages.pengasuh');
})->name('pengasuh');

Route::get('/download', function () {
    return view('pages.download');
})->name('download');

Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');

// SDNJ
Route::get('/pendidikan/sdnj', function () {
    return view('pages.pendidikan.sdnj');
})->name('pendidikan.sdnj');
// SMPNJ
Route::get('/pendidikan/smpnj', function () {
    return view('pages.pendidikan.smpnj');
})->name('pendidikan.smpnj');
// SMKNJ
Route::get('/pendidikan/smknj', function () {
    return view('pages.pendidikan.smknj');
})->name('pendidikan.smknj');
// AKNJ
Route::get('/pendidikan/aknj', function () {
    return view('pages.pendidikan.aknj');
})->name('pendidikan.aknj');
// Madrasah Diniyah
Route::get('/pendidikan/madrasah-diniyah', function () {
    return view('pages.pendidikan.madrasah-diniyah');
})->name('pendidikan.madrasah-diniyah');
// Tahsin AlQuran
Route::get('/pendidikan/tahsin', function () {
    return view('pages.pendidikan.tahsin');
})->name('pendidikan.tahsin');
// Tahfidzul Qur'an
Route::get('/pendidikan/tahfidz', function () {
    return view('pages.pendidikan.tahfidz');
})->name('pendidikan.tahfidz');
// Program Bahasa Asing
Route::get('/pendidikan/bahasa-asing', function () {
    return view('pages.pendidikan.bahasa-asing');
})->name('pendidikan.bahasa-asing');
// Home HSN
Route::get('/berita/hari-santri-2026', function () {
    return view('pages.berita.hari-santri');
})->name('berita.hari-santri');
