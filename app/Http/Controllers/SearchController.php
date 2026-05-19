<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        // 1. Валидация входных данных
        $request->validate([
            's' => 'required|string|min:3' // минимум 3 символа
        ]);

        // 2. Получаем поисковый запрос
        $s = $request->input('s');
        
        // 3. Поиск: используем скоп like(), подгружаем категорию, пагинируем
        $posts = Post::like($s)
            ->with('category')
            ->orderBy('id', 'desc')
            ->paginate(5);
        
        // 4. Возвращаем представление с результатами
        return view('posts.search', compact('posts', 's'));
    }
}