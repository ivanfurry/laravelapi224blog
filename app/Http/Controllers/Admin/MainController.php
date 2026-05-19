<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;

class MainController extends Controller
{
    /**
     * Отображение главной страницы админ-панели
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Получаем количество записей для статистики
        // Используем count() напрямую — это эффективно для простых подсчётов
        $postsCount = Post::count();
        $categoriesCount = Category::count();
        $tagsCount = Tag::count();
        $usersCount = User::count();

        // Опционально: можно добавить кэширование для снижения нагрузки на БД
        // $postsCount = cache()->remember('admin.stats.posts', 300, fn() => Post::count());

        return view('admin.index', compact(
            'postsCount',
            'categoriesCount', 
            'tagsCount',
            'usersCount'
        ));
    }
}