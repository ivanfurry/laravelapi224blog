@extends('layouts.app')
@section('title', 'Поиск: ' . $s)

@section('content')
{{-- Хлебные крошки --}}
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
        <li class="breadcrumb-item active">Поиск: {{ $s }}</li>
    </ol>
</nav>

<div class="row">
    <div class="col-lg-8">
        <h2 class="mb-4">Результаты поиска: "{{ $s }}"</h2>
        
        @if($posts->count())
            @foreach($posts as $post)
                {{-- Карточка поста (как в index.blade.php) --}}
                <div class="card mb-4">
                    <div class="card-body">
                        <h5><a href="{{ route('posts.single', $post->slug) }}">{{ $post->title }}</a></h5>
                        <p>{!! Str::limit($post->description, 150) !!}</p>
                        <small>{{ $post->getPostDate() }} | 👁️ {{ $post->views }}</small>
                    </div>
                </div>
            @endforeach
        @else
            <div class="alert alert-info text-center py-5">
                <h5>🔍 Ничего не найдено по запросу "{{ $s }}"</h5>
                <p>Попробуйте изменить ключевые слова или проверить правописание.</p>
                <a href="{{ route('home') }}" class="btn btn-primary">На главную</a>
            </div>
        @endif
    </div>
    <div class="col-lg-4">
        @include('layouts.sidebar')
    </div>
</div>

{{-- Пагинация с сохранением параметра поиска --}}
<div class="d-flex justify-content-center mt-4">
    {{ $posts->appends(['s' => $s])->links() }}
</div>
@endsection