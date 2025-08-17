<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotificationController;



Route::get('/', function () {
    return view('welcome');
});


Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'dashboard'])
    ->name('dashboard')
    ->middleware('auth');

  Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
 Route::post('/posts/create', [PostController::class, 'store'])->name('posts.store');
Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');


Route::post('/comment/create', [CommentController::class, 'store'])->name('comment.store');

Route::get('/notifications', [NotificationController::class, 'index'])->middleware('auth');
Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->middleware('auth');
Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->middleware('auth');
Route::patch('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->middleware('auth');
