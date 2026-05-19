@extends('layouts.app')

@section('title', 'Категория: ' . $category->title)

@section('content')
{{-- Хлебные крошки --}}
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('home') }}">Главная</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            {{ $category->title }}
        </li>
    </ol>
</nav>

<div class="row">
    <div class="col-lg-8">
        {{-- Заголовок категории --}}
        <div class="category-header mb-4 pb-3 border-bottom">
            <h2 class="mb-1">📂 {{ $category->title }}</h2>
            <p class="text-muted mb-0">
                Найдено статей: <strong>{{ $posts->total() }}</strong>
            </p>
        </div>

        {{-- Список постов --}}
        @forelse($posts as $post)
        <article class="card mb-4 shadow-sm hover-shadow">
            @if($post->image)
                <img src="{{ asset('storage/' . $post->image) }}" 
                     class="card-img-top" 
                     alt="{{ $post->title }}"
                     style="height: 200px; object-fit: cover;">
            @endif
            <div class="card-body">
                <h5 class="card-title">
                    <a href="{{ route('posts.single', $post->slug) }}" 
                       class="text-decoration-none text-dark stretched-link">
                        {{ $post->title }}
                    </a>
                </h5>
                <p class="card-text text-muted">
                    {!! Str::limit($post->description, 150) !!}
                </p>
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="meta text-muted small">
                        <span class="me-2">
                            <i class="bi bi-calendar3"></i> {{ $post->getPostDate() }}
                        </span>
                        <span>
                            <i class="bi bi-eye"></i> {{ $post->views }}
                        </span>
                    </div>
                    <a href="{{ route('posts.single', $post->slug) }}" 
                       class="btn btn-sm btn-outline-primary mt-2 mt-md-0">
                        Читать далее →
                    </a>
                </div>
            </div>
        </article>
        @empty
        {{-- Пустое состояние --}}
        <div class="text-center py-5">
            <i class="bi bi-folder-x display-1 text-muted"></i>
            <h4 class="mt-3">В этой категории пока нет статей</h4>
            <p class="text-muted">Загляните позже или выберите другую категорию.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">
                Вернуться на главную
            </a>
        </div>
        @endforelse

        {{-- Пагинация --}}
        @if($posts->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $posts->links() }}
        </div>
        @endif
    </div>

    {{-- Сайдбар --}}
    <div class="col-lg-4">
        @include('layouts.sidebar')
    </div>
</div>
@endsection

@push('styles')
<style>
    .hover-shadow { transition: box-shadow 0.3s; }
    .hover-shadow:hover { box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
    .stretched-link::after { z-index: 1; }
</style>
@endpush