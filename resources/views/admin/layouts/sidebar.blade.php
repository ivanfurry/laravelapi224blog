<aside class="sidebar bg-light p-3 rounded shadow-sm">
    {{-- Популярные статьи --}}
    <h4 class="mb-3 pb-2 border-bottom">
        <i class="bi bi-fire text-danger"></i> Популярные статьи
    </h4>
    <ul class="list-unstyled">
        @forelse($popularPosts as $post)
            <li class="mb-3 pb-2 border-bottom">
                <a href="{{ route('posts.single', $post->slug) }}" 
                   class="text-decoration-none text-dark fw-medium d-block">
                    {{ Str::limit($post->title, 60) }}
                </a>
                <div class="d-flex justify-content-between align-items-center mt-1">
                    <small class="text-muted">
                        <i class="bi bi-calendar3"></i> {{ $post->getPostDate() }}
                    </small>
                    <small class="text-muted">
                        <i class="bi bi-eye"></i> {{ $post->views }}
                    </small>
                </div>
            </li>
        @empty
            <li class="text-muted small">Популярных статей пока нет</li>
        @endforelse
    </ul>

    {{-- Категории --}}
    <h4 class="mb-3 pb-2 border-bottom mt-4">
        <i class="bi bi-folder2-open text-primary"></i> Категории
    </h4>
    <ul class="list-unstyled">
        @forelse($popularCategories as $category)
            <li class="mb-2">
                <a href="{{ route('categories.single', $category->slug) }}" 
                   class="text-decoration-none text-dark d-flex justify-content-between align-items-center">
                    <span>{{ $category->title }}</span>
                    <span class="badge bg-secondary rounded-pill">
                        {{ $category->posts_count }}
                    </span>
                </a>
            </li>
        @empty
            <li class="text-muted small">Категорий пока нет</li>
        @endforelse
    </ul>

    {{-- Теги (опционально) --}}
    @if(isset($popularTags) && $popularTags->count())
        <h4 class="mb-3 pb-2 border-bottom mt-4">
            <i class="bi bi-tags text-success"></i> Теги
        </h4>
        <div class="d-flex flex-wrap gap-1">
            @foreach($popularTags as $tag)
                <a href="{{ route('tags.single', $tag->slug) }}" 
                   class="badge bg-light text-dark text-decoration-none border hover-bg-primary">
                    {{ $tag->name }}
                </a>
            @endforeach
        </div>
    @endif
</aside>