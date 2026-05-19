<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Список категорий в админке
     */
    public function index()
    {
        $categories = Category::paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Форма создания категории
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Сохранение новой категории
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:categories,title',
        ]);

        Category::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', '✅ Категория добавлена');
    }

    /**
     * Форма редактирования категории
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Обновление категории
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:categories,title,' . $id,
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', '✅ Изменения сохранены');
    }

    /**
     * Удаление категории
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        
        // Опционально: проверка, есть ли посты в категории
        if ($category->posts()->count() > 0) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', '⚠️ Нельзя удалить категорию, в которой есть статьи');
        }
        
        $category->delete();
        
        return redirect()
            ->route('admin.categories.index')
            ->with('success', '🗑️ Категория удалена');
    }

    public function show($slug)
    {
        // Получаем категорию по slug или 404
        $category = Category::where('slug', $slug)->firstOrFail();
        
        // Получаем посты этой категории с пагинацией
        $posts = $category->posts()
            ->orderBy('id', 'desc')
            ->paginate(5);
        
        return view('categories.show', compact('category', 'posts'));
    }
}