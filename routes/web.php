<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\BorrowRequestController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Login, register, logout, password reset (laravel/ui built-in authentication)
Auth::routes();
Route::redirect('/home', '/'); // laravel/ui defaults to /home

Route::get('/', HomeController::class)->name('home');

/* ---------------- Logged-in users ---------------- */
// These are declared BEFORE the public show routes so /items/create isn't read as /items/{item}.
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

    // Module 1: Share & Borrow
    Route::resource('items', ItemController::class)->except(['index', 'show']);
    Route::post('items/{item}/borrow', [BorrowRequestController::class, 'store'])->name('borrow.store');
    Route::get('borrow-requests', [BorrowRequestController::class, 'index'])->name('borrow.index');
    Route::patch('borrow-requests/{borrowRequest}', [BorrowRequestController::class, 'update'])->name('borrow.update');
    Route::delete('borrow-requests/{borrowRequest}', [BorrowRequestController::class, 'destroy'])->name('borrow.destroy');

    // Module 2: Community Alerts
    Route::resource('alerts', AlertController::class)->except(['index', 'show']);
    Route::post('alerts/{alert}/same-here', [AlertController::class, 'confirm'])->name('alerts.confirm');
    Route::patch('alerts/{alert}/resolve', [AlertController::class, 'resolve'])->name('alerts.resolve');

    // Module 3: Posts + Comments
    Route::resource('posts', PostController::class)->except(['index', 'show']);
    Route::post('posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::get('comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');
    Route::put('comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

/* ---------------- Public browsing ---------------- */
Route::resource('items', ItemController::class)->only(['index', 'show']);
Route::resource('alerts', AlertController::class)->only(['index', 'show']);
Route::resource('posts', PostController::class)->only(['index', 'show']);

/* ---------------- Admin panel (auth + IsAdmin middleware) ---------------- */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', Admin\CategoryController::class)->except('show');
    Route::resource('users', Admin\UserController::class)->only(['index', 'destroy']);
    Route::patch('users/{user}/role', [Admin\UserController::class, 'toggleRole'])->name('users.role');
    Route::resource('items', Admin\ItemController::class)->only(['index', 'destroy']);
    Route::resource('alerts', Admin\AlertController::class)->only(['index', 'destroy']);
    Route::resource('posts', Admin\PostController::class)->only(['index', 'destroy']);
});
