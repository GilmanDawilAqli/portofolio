<?php

use App\Http\Controllers\Admin\WorkExperienceController as AdminWorkExperienceController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\SkillController as AdminSkillController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Memakai Sidebar Layout)
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/about', [PortfolioController::class, 'about'])->name('portfolio.about');
Route::get('/projects', [PortfolioController::class, 'projects'])->name('portfolio.projects');
Route::get('/projects/{project:slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

// Halaman Admin
Route::prefix('admin')->name('admin.')->group(function () {
    // Login & Logout (Bebas Akses)
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Terproteksi Middleware AdminAuth
    Route::middleware('admin.auth')->group(function () {
        Route::resource('projects', AdminProjectController::class)->except(['show']);
        Route::resource('skills', AdminSkillController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);
        Route::resource('experiences', AdminWorkExperienceController::class)->except(['show']);

        Route::get('profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [AdminProfileController::class, 'update'])->name('profile.update');
    });
});