<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// --- HALAMAN PENGUNJUNG (FRONT-END) ---
Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/informasi', [PageController::class, 'informasi'])->name('informasi');
Route::get('/fasilitas', [PageController::class, 'fasilitas'])->name('fasilitas');
Route::get('/gazebo', [PageController::class, 'gazebo'])->name('gazebo');
Route::get('/pricelist', [PageController::class, 'pricelist'])->name('pricelist');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');

// --- HALAMAN AUTHENTICATION ---
Route::get('/login', [PageController::class, 'login'])->name('login');

// --- HALAMAN ADMIN (BACK-END) ---
// Catatan: Jika kamu punya AdminController, ubah PageController di bawah menjadi AdminController
Route::get('/admin/dashboard', [PageController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/status-gazebo', [PageController::class, 'status_gazebo'])->name('admin.status_gazebo');
Route::get('/admin/kelola-harga', [PageController::class, 'kelola_harga'])->name('admin.kelola_harga');
Route::get('/admin/kelola-fasilitas', [PageController::class, 'kelola_fasilitas'])->name('admin.kelola_fasilitas');

// Rute untuk menampilkan halaman login (sudah ada)
// --- HALAMAN AUTHENTICATION ---
Route::get('/login', [PageController::class, 'login'])->name('login');

// PERBAIKAN DI SINI: Tambahkan ->name('login.process')
Route::post('/login', [PageController::class, 'prosesLogin'])->name('login.process');

// Tambahkan rute logout ini
Route::post('/logout', [PageController::class, 'logout'])->name('logout');