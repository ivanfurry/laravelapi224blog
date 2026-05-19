<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\PostController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('admin')->group(function () {
    // Главная страница админки
    Route::get('/', function () {
        return view('admin.index');
    })->name('admin.index');

    // Ресурсный маршрут. Без глобального имени группы, чтобы имена остались categories.*
    Route::resource('categories', CategoryController::class);
    Route::resource('tags', TagController::class)->names('tags');
    Route::resource('posts', PostController::class)->names('posts');
});
