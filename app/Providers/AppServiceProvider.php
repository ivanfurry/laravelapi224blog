<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Post;
use App\Models\Category;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Передача данных в сайдбар на каждую страницу
        View::composer('layouts.sidebar', function ($view) {
            // Топ-5 популярных постов по просмотрам
            $popularPosts = Post::orderBy('views', 'desc')->take(5)->get();
            
            // Категории, отсортированные по количеству статей
            $popularCategories = Category::withCount('posts')
                ->orderBy('posts_count', 'desc')
                ->take(8)
                ->get();

            $view->with('popularPosts', $popularPosts)
                 ->with('popularCategories', $popularCategories);
        });
    }
}
