<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ClinicLocationController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\ActivityController as AdminActivityController;
use App\Http\Controllers\Admin\ClinicLocationController as AdminClinicLocationController;
use App\Http\Controllers\Admin\SliderController as AdminSliderController;

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
Route::get('/doctors/search', [DoctorController::class, 'search'])->name('doctors.search');
Route::get('/doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');

// About Routes
Route::get('/about', [AboutController::class, 'index'])->name('about.index');
Route::get('/about/profil', [AboutController::class, 'profil'])->name('about.profil');
Route::get('/about/struktur', [AboutController::class, 'struktur'])->name('about.struktur');
Route::get('/about/visimisi', [AboutController::class, 'visimisi'])->name('about.visimisi');

// Clinic Locations Routes
Route::get('/lokasi-klinik', [ClinicLocationController::class, 'index'])->name('clinic-locations.index');
Route::get('/lokasi-klinik/search', [ClinicLocationController::class, 'search'])->name('clinic-locations.search');
Route::get('/lokasi-klinik/nearest', [ClinicLocationController::class, 'nearest'])->name('clinic-locations.nearest');
Route::get('/lokasi-klinik/{clinicLocation}', [ClinicLocationController::class, 'show'])->name('clinic-locations.show');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    
    // Protected Admin Routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Resource Routes
        Route::resource('doctors', AdminDoctorController::class);
        Route::resource('services', AdminServiceController::class);
        Route::resource('testimonials', AdminTestimonialController::class);
        Route::resource('faqs', AdminFaqController::class);
        Route::resource('pages', AdminPageController::class);
        Route::resource('activities', AdminActivityController::class);
        Route::resource('clinic-locations', AdminClinicLocationController::class);
        Route::resource('sliders', AdminSliderController::class);
    });
});
