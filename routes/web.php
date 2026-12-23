<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PictureController;
use App\Http\Controllers\PictureManagementController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Home / Favorites
Route::get('/', [HomeController::class, 'index'])->name('home');

// Gallery
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');

// Authors
Route::get('/authors', [AuthorController::class, 'index'])->name('authors.index');
Route::get('/authors/{id}', [AuthorController::class, 'show'])->name('authors.show');

// Picture details (for modal/API)
Route::get('/pictures/{id}', [PictureController::class, 'show'])->name('pictures.show');

// User Picture Management (authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/my-pictures', [PictureManagementController::class, 'index'])->name('pictures.index');
    Route::get('/my-pictures/create', [PictureManagementController::class, 'create'])->name('pictures.create');
    Route::post('/my-pictures', [PictureManagementController::class, 'store'])->name('pictures.store');
    Route::get('/my-pictures/{picture}/edit', [PictureManagementController::class, 'edit'])->name('pictures.edit');
    Route::put('/my-pictures/{picture}', [PictureManagementController::class, 'update'])->name('pictures.update');
    Route::delete('/my-pictures/{picture}', [PictureManagementController::class, 'destroy'])->name('pictures.destroy');

    // Profile Management
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
});

// Auth routes (Laravel Breeze style)
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::get('/register', fn() => view('auth.register'))->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);

// Password reset
Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('password.request');
Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', fn($token) => view('auth.reset-password', ['token' => $token]))->name('password.reset');
Route::post('/reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');

// Admin Panel Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}', [AdminController::class, 'showUser'])->name('users.show');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    // Picture Management (Admin)
    Route::get('/pictures', [AdminController::class, 'pictures'])->name('pictures.index');
    Route::get('/pictures/{picture}', [AdminController::class, 'showPicture'])->name('pictures.show');
    Route::put('/pictures/{picture}', [AdminController::class, 'updatePicture'])->name('pictures.update');
    Route::delete('/pictures/{picture}', [AdminController::class, 'destroyPicture'])->name('pictures.destroy');

    // Page Management
    Route::get('/pages', [AdminController::class, 'pages'])->name('pages.index');
    Route::post('/pages/{page}/toggle-visibility', [AdminController::class, 'togglePageVisibility'])->name('pages.toggle-visibility');
    Route::delete('/pages/{page}', [AdminController::class, 'destroyPage'])->name('pages.destroy');
});