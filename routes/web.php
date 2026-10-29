<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PendidikanController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita/{slug}', [HomeController::class, 'detailPost'])->name('post.detail');

Route::get('/profil', function () {
    return view('pages.profil');
})->name('profil');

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
