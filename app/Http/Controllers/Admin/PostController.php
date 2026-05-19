<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Список статей в админке
     */
    public function index()
    {
        $posts = Post::with('category')
            ->orderBy('id', 'desc')
            ->paginate(10);
        
        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Форма создания статьи
     */
    public function create()
    {
        $categories = Category::all();
        $tags = Tag::pluck('name', 'id'); // name, а не title (по модели Tag)
        
        return view('admin.posts.create', compact('categories', 'tags'));
    }

    /**
     * Сохранение новой статьи
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:posts,slug',
            'description' => 'required|string',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'views' => 'nullable|integer|min:0',
        ]);

        $data = $request->except('image');
        
        // Генерируем slug, если не передан
        $data['slug'] = $request->slug ?? Str::slug($request->title);
        
        // Обработка изображения
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $data['image'] = $path;
        }

        $post = Post::create($data);
        
        // Синхронизация тегов
        if ($request->has('tags')) {
            $post->tags()->sync($request->input('tags', []));
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('success', '✅ Статья успешно создана');
    }

    /**
     * Форма редактирования статьи
     */
    public function edit($id)
    {
        $post = Post::with('tags')->findOrFail($id);
        $categories = Category::all();
        $tags = Tag::pluck('name', 'id');
        
        return view('admin.posts.edit', compact('post', 'categories', 'tags'));
    }

    /**
     * Обновление статьи
     */
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug,' . $post->id,
            'description' => 'required|string',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->except('image');
        
        // Обработка нового изображения
        if ($request->hasFile('image')) {
            // Удаляем старое изображение
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }
            $path = $request->file('image')->store('posts', 'public');
            $data['image'] = $path;
        }

        $post->update($data);
        
        // Синхронизация тегов
        if ($request->has('tags')) {
            $post->tags()->sync($request->input('tags', []));
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('success', '✅ Статья успешно обновлена');
    }

    /**
     * Удаление статьи
     */
    public function destroy(Post $post)
    {
        // Удаляем изображение, если есть
        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }
        
        $post->delete();
        
        return redirect()
            ->route('admin.posts.index')
            ->with('success', '🗑️ Статья удалена');
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->with(['category', 'tags'])
            ->firstOrFail();
        
        $post->increment('views');
        $post->refresh();

        return view('posts.show', compact('post'));
    }
}