@extends('layouts.app')
@section('title', $post->title)

@section('content')
<div class="row">
    <div class="col-lg-8">
        <!-- Навигация -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
                <li class="breadcrumb-item"><a href="{{ route('categories.single', $post->category->slug) }}">{{ $post->category->title }}</a></li>
                <li class="breadcrumb-item active">{{ $post->title }}</li>
            </ol>
        </nav>

        <article>
            <h1 class="mb-2">{{ $post->title }}</h1>
            <div class="text-muted mb-4">
                <small>📅 {{ $post->getPostDate() }}</small> | 
                <small>👁️ {{ $post->views }} просмотров</small>
            </div>

            @if($post->image)
                <img src="{{ asset('storage/' . $post->image) }}" class="img-fluid rounded mb-4 w-100" alt="{{ $post->title }}">
            @endif

            <div class="post-content fs-5 mb-4">
                {!! $post->content !!}
            </div>

            <div class="mb-4">
                <strong>🏷️ Теги:</strong>
                @forelse($post->tags as $tag)
                    <a href="{{ route('tags.single', $tag->slug) }}" class="btn btn-sm btn-outline-secondary me-1 mt-1">{{ $tag->name }}</a>
                @empty
                    <span class="text-muted">Тегов нет</span>
                @endforelse
            </div>
        </article>
    </div>
    <div class="col-lg-4">
        @include('layouts.sidebar')
    </div>
</div>
@endsection