<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    /**
     * Список тегов в админке
     */
    public function index()
    {
        $tags = Tag::paginate(15);
        return view('admin.tags.index', compact('tags'));
    }

    /**
     * Форма создания тега
     */
    public function create()
    {
        return view('admin.tags.create');
    }

    /**
     * Сохранение нового тега
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name',
        ]);

        Tag::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()
            ->route('admin.tags.index')
            ->with('success', '✅ Тег добавлен');
    }

    /**
     * Форма редактирования тега
     */
    public function edit($id)
    {
        $tag = Tag::findOrFail($id);
        return view('admin.tags.edit', compact('tag'));
    }

    /**
     * Обновление тега
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name,' . $id,
        ]);

        $tag = Tag::findOrFail($id);
        $tag->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()
            ->route('admin.tags.index')
            ->with('success', '✅ Изменения сохранены');
    }

    /**
     * Удаление тега
     */
    public function destroy($id)
    {
        $tag = Tag::findOrFail($id);
        
        // Опционально: проверка, есть ли посты с этим тегом
        if ($tag->posts()->count() > 0) {
            return redirect()
                ->route('admin.tags.index')
                ->with('error', '⚠️ Нельзя удалить тег, который используется в статьях');
        }
        
        $tag->delete();
        
        return redirect()
            ->route('admin.tags.index')
            ->with('success', '🗑️ Тег удалён');
    }

    public function show($slug)
    {
        // Получаем тег по slug или 404
        $tag = Tag::where('slug', $slug)->firstOrFail();
        
        // Получаем посты с этим тегом с пагинацией
        $posts = $tag->posts()
            ->orderBy('id', 'desc')
            ->paginate(5);
        
        return view('tags.show', compact('tag', 'posts'));
    }
}