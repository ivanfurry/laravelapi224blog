<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\MainController;

// ==================== ПУБЛИЧНЫЕ МАРШРУТЫ ====================

Route::get('/', [PostController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/article/{slug}', [PostController::class, 'show'])->name('posts.single');
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('categories.single');
Route::get('/tag/{slug}', [TagController::class, 'show'])->name('tags.single');

// ==================== АУТЕНТИФИКАЦИЯ ====================

// Гостевые маршруты (регистрация, вход)
Route::middleware('guest')->group(function () {
    Route::get('/register', [UserController::class, 'create'])->name('register.create');
    Route::post('/register', [UserController::class, 'store'])->name('register.store');
    
    Route::get('/login', [UserController::class, 'loginForm'])->name('login.create');
    Route::post('/login', [UserController::class, 'login'])->name('login');
});

// Выход — доступен ЛЮБОМУ авторизованному пользователю (не только админу!)
Route::middleware('auth')->post('/logout', [UserController::class, 'logout'])->name('logout');

// ==================== АДМИН-ПАНЕЛЬ ====================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        
        Route::get('/', [MainController::class, 'index'])->name('index');
        
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
        Route::resource('posts', \App\Http\Controllers\Admin\PostController::class);
        Route::resource('tags', \App\Http\Controllers\Admin\TagController::class);
        
        // В админке можно использовать тот же маршрут 'logout'
        // или создать отдельный, который просто редиректит на общий
        Route::post('/logout', function (\Illuminate\Http\Request $request) {
            return redirect()->route('logout');
        })->name('logout');
    });