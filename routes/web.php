<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Route halaman publik portal BAPETEN
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('public.lang');
Route::get('/', [HomeController::class, 'index'])->name('public.home');
Route::get('/profil', [HomeController::class, 'profil'])->name('public.profil');
Route::get('/layanan-publik', [HomeController::class, 'layanan'])->name('public.layanan');
Route::get('/publikasi', [PostController::class, 'index'])->name('public.publikasi');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('public.berita.detail');
Route::get('/i-consep', [HomeController::class, 'iconsep'])->name('public.iconsep');
Route::get('/syarat-dan-kondisi', [HomeController::class, 'syarat'])->name('public.syarat');
Route::get('/kontak-kami', [HomeController::class, 'kontak'])->name('public.kontak');
