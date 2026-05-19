@extends('admin.layouts.layout')

@section('title', 'Статьи')

@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>📰 Статьи</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Админ-панель</a></li>
                    <li class="breadcrumb-item active">Статьи</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Список статей</h3>
                        <div class="card-tools">
                            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Создать статью
                            </a>
                        </div>
                    </div>

                    <div class="card-body table-responsive p-0">
                        <table class="table table-striped table-hover text-nowrap">
                            <thead>
                                <tr>
                                    <th style="width: 50px">#</th>
                                    <th>Заголовок</th>
                                    <th>Категория</th>
                                    <th>Просмотры</th>
                                    <th>Дата</th>
                                    <th style="width: 150px">Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($posts as $post)
                                <tr>
                                    <td>{{ $post->id }}</td>
                                    <td>
                                        <strong>{{ Str::limit($post->title, 50) }}</strong><br>
                                        <small class="text-muted"><code>{{ $post->slug }}</code></small>
                                    </td>
                                    <td>
                                        <span class="badge badge-info">{{ $post->category->title ?? '—' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-secondary">{{ $post->views }}</span>
                                    </td>
                                    <td>{{ $post->created_at->format('d.m.Y') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('posts.single', $post->slug) }}" 
                                               class="btn btn-info" 
                                               title="Посмотреть на сайте"
                                               target="_blank">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.posts.edit', $post->id) }}" 
                                               class="btn btn-warning" 
                                               title="Редактировать">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.posts.destroy', $post->id) }}" 
                                                  method="POST" 
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-danger" 
                                                        title="Удалить"
                                                        onclick="return confirm('Удалить статью «{{ $post->title }}»?');">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-newspaper fa-2x mb-2 d-block"></i>
                                        Статьи пока не созданы
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer clearfix">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection