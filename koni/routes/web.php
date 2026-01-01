<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\GoogleLoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\CaborController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\StrukturOrganisasiController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/profil', [FrontendController::class, 'profil'])->name('profil');
Route::get('/struktur-organisasi', [FrontendController::class, 'strukturOrganisasi'])->name('struktur-organisasi');
Route::get('/cabang-olahraga', [FrontendController::class, 'cabor'])->name('cabor');
Route::get('/cabang-olahraga/{slug}', [FrontendController::class, 'caborDetail'])->name('cabor.detail');
Route::get('/berita', [FrontendController::class, 'berita'])->name('berita');
Route::get('/berita/{slug}', [FrontendController::class, 'beritaDetail'])->name('berita.detail');
Route::get('/galeri', [FrontendController::class, 'galeri'])->name('galeri');
Route::get('/event', [FrontendController::class, 'event'])->name('event');
Route::get('/event/{slug}', [FrontendController::class, 'eventDetail'])->name('event.detail');
Route::get('/pengumuman', [FrontendController::class, 'pengumuman'])->name('pengumuman');
Route::get('/pengumuman/{slug}', [FrontendController::class, 'pengumumanDetail'])->name('pengumuman.detail');
Route::get('/kontak', [FrontendController::class, 'kontak'])->name('kontak');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
    // Google OAuth Routes
    Route::get('/auth/google', [GoogleLoginController::class, 'redirectToGoogle'])->name('google.login');
    Route::get('/auth/google/callback', [GoogleLoginController::class, 'handleGoogleCallback'])->name('google.callback');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// Routes untuk Profile (bisa diakses admin dan user cabor)
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Profile - untuk edit email dan password
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Routes untuk Cabor (bisa diakses admin dan user cabor)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'cabor'])->group(function () {
    // Cabor CRUD - bisa diakses admin dan user cabor
    Route::resource('cabor', CaborController::class)->except(['show']);
});

// Routes khusus untuk Admin saja
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Berita CRUD
    Route::resource('berita', BeritaController::class)->except(['show']);
    
    // Galeri CRUD
    Route::resource('galeri', GaleriController::class)->except(['show']);
    
    // Pengumuman CRUD
    Route::resource('pengumuman', PengumumanController::class)->except(['show']);
    
    // Event CRUD
    Route::resource('event', EventController::class)->except(['show']);
    
    // User Management
    Route::resource('user', UserController::class)->except(['show']);

    // Struktur Organisasi CRUD
    Route::resource('struktur', StrukturOrganisasiController::class)->except(['show']);
});
