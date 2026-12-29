<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\HeroSlideController as AdminHeroSlideController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\SiteLinkController as AdminSiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\TourGalleryController as AdminTourGalleryController;
use App\Http\Controllers\Admin\TourPackageController as AdminTourPackageController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Public\FacilityController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PostController;
use App\Http\Controllers\Public\ProfileController;
use App\Http\Controllers\Public\StudyProgramController;
use App\Http\Controllers\Public\TourGalleryController;
use App\Http\Controllers\Public\TourPackageController;
use Illuminate\Support\Facades\Route;

// Rute Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfileController::class, 'index'])->name('profil.index');
Route::get('/profil/{slug}', [ProfileController::class, 'show'])->name('profil.show');

Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('program-studi.index');
Route::get('/program-studi/{slug}', [StudyProgramController::class, 'show'])->name('program-studi.show');

Route::get('/fasilitas', [FacilityController::class, 'index'])->name('fasilitas.index');
Route::get('/fasilitas/{slug}', [FacilityController::class, 'show'])->name('fasilitas.show');

Route::get('/berita', [PostController::class, 'index'])->name('berita.index');
Route::get('/pengumuman', [PostController::class, 'announcements'])->name('pengumuman.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('berita.show');

Route::get('/paket-wisata', [TourPackageController::class, 'index'])->name('paket-wisata.index');
Route::get('/paket-wisata/{slug}', [TourPackageController::class, 'show'])->name('paket-wisata.show');

Route::get('/galeri-wisata', [TourGalleryController::class, 'index'])->name('galeri-wisata.index');

// Rute Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [LoginController::class, 'login'])->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Modul yang dapat dikelola oleh Admin & Editor
        Route::middleware('role:admin,editor')->group(function () {
            Route::resource('posts', AdminPostController::class)->except(['show']);
            Route::resource('tour-packages', AdminTourPackageController::class)->except(['show']);
            Route::resource('tour-galleries', AdminTourGalleryController::class)->except(['show']);
        });

        // Modul Master & Manajemen Pengguna (Khusus Admin; Editor mendapat 403)
        Route::middleware('role:admin')->group(function () {
            Route::resource('hero-slides', AdminHeroSlideController::class)->except(['show']);
            Route::resource('pages', AdminPageController::class)->only(['index', 'edit', 'update']);
            Route::resource('study-programs', AdminStudyProgramController::class)->except(['show']);
            Route::resource('facilities', AdminFacilityController::class)->except(['show']);
            Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);
            Route::resource('site-links', AdminSiteLinkController::class)->except(['show']);
            Route::resource('users', AdminUserController::class)->except(['show']);
        });
    });
});
