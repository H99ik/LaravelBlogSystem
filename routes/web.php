<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CommentController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home (stock welcome)
Route::view('/', 'welcome')->name('home');

// Dashboard (must be logged-in + verified) — uses controller so counts load
Route::middleware(['auth', 'verified'])->get(
    '/dashboard',
    [DashboardController::class, 'index']
)->name('dashboard');

// Authenticated area
Route::middleware('auth')->group(function () {
    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Posts CRUD for all logged-in users
    Route::resource('posts', PostController::class);

    // Comments: store & delete (only for authenticated users)
Route::post('posts/{post}/comments', [CommentController::class, 'store'])
    ->name('posts.comments.store');

Route::delete('comments/{comment}', [CommentController::class, 'destroy'])
    ->name('comments.destroy');


    // Admin/Editor only CRUD
    Route::middleware('role:admin|editor')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('tags', TagController::class)->except(['show']);
    });

    // === Role-based dashboards ===
    Route::middleware('role:admin')->get('/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    Route::middleware('role:editor')->get('/editor', [DashboardController::class, 'editor'])->name('dashboard.editor');
    Route::middleware('role:user')->get('/user', [DashboardController::class, 'user'])->name('dashboard.user');

    // Optional debug helper — remove in production
    Route::get('/_whoami', function () {
        if (!auth()->check()) return 'not logged in';
        return [
            'id'    => auth()->id(),
            'email' => auth()->user()->email,
            'role'  => auth()->user()->role ?? null,
        ];
    });
});

// Auth routes (login/register/etc.)
require __DIR__ . '/auth.php';