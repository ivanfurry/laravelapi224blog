@extends('admin.layouts.layout')

@section('title', 'Редактирование: ' . $category->title)

@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>✏️ Редактирование категории</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.index') }}">Админ-панель</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.categories.index') }}">Категории</a>
                    </li>
                    <li class="breadcrumb-item active">{{ $category->title }}</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Изменение: {{ $category->title }}</h3>
                    </div>

                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="card-body">
                            {{-- Название категории --}}
                            <div class="form-group">
                                <label for="title">Название <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="title" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       id="title" 
                                       placeholder="Введите название категории" 
                                       value="{{ old('title', $category->title) }}"
                                       required
                                       autofocus>
                                @error('title')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">
                                    Например: «Маркетинг», «Заработок», «Технологии»
                                </small>
                            </div>

                            {{-- Slug (автоматическая генерация) --}}
                            <div class="form-group">
                                <label for="slug">Slug (URL) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">{{ url('/category') }}/</span>
                                    </div>
                                    <input type="text" 
                                           name="slug" 
                                           class="form-control @error('slug') is-invalid @enderror" 
                                           id="slug" 
                                           placeholder="slug-kategorii" 
                                           value="{{ old('slug', $category->slug) }}"
                                           required>
                                </div>
                                @error('slug')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">
                                    Уникальный идентификатор в URL. Генерируется автоматически из названия.
                                </small>
                            </div>

                            {{-- Информация о категории --}}
                            <div class="form-group">
                                <label>Информация</label>
                                <div class="form-control-plaintext">
                                    <small class="text-muted">
                                        <strong>ID:</strong> {{ $category->id }}<br>
                                        <strong>Создана:</strong> {{ $category->created_at->format('d.m.Y H:i') }}<br>
                                        <strong>Статей в категории:</strong> 
                                        <a href="{{ route('admin.posts.index') }}?category_id={{ $category->id }}">
                                            {{ $category->posts_count ?? $category->posts()->count() }}
                                        </a>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Сохранить изменения
                            </button>
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-default">
                                <i class="fas fa-arrow-left"></i> Отмена
                            </a>
                            {{-- Кнопка удаления (опционально) --}}
                            <button type="button" 
                                    class="btn btn-danger float-right" 
                                    data-toggle="modal" 
                                    data-target="#deleteModal">
                                <i class="fas fa-trash"></i> Удалить
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Справка --}}
            <div class="col-md-4">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">💡 Подсказка</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <strong>Название</strong> — отображается на сайте для пользователей.
                            </li>
                            <li class="mb-2">
                                <strong>Slug</strong> — часть URL, должна быть уникальной и латиницей.
                            </li>
                            <li class="mb-2">
                                <strong>Пример:</strong><br>
                                Название: <code>Заработок в интернете</code><br>
                                Slug: <code>zarabotok-v-internete</code>
                            </li>
                            <li class="mb-2">
                                <strong>⚠️ Внимание:</strong><br>
                                Изменение slug может привести к неработающим ссылкам, если на статью уже есть внешние ссылки.
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Быстрые действия --}}
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">⚡ Быстрые действия</h3>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('categories.single', $category->slug) }}" 
                           class="btn btn-success btn-block mb-2" 
                           target="_blank">
                            <i class="fas fa-external-link-alt"></i> Посмотреть на сайте
                        </a>
                        <a href="{{ route('admin.posts.create') }}?category_id={{ $category->id }}" 
                           class="btn btn-primary btn-block">
                            <i class="fas fa-plus"></i> Добавить статью в эту категорию
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Модальное окно подтверждения удаления --}}
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">🗑️ Подтверждение удаления</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Вы действительно хотите удалить категорию <strong>"{{ $category->title }}"</strong>?</p>
                
                @if(($category->posts_count ?? $category->posts()->count()) > 0)
                    <div class="alert alert-warning">
                        <strong>⚠️ Внимание!</strong><br>
                        В этой категории есть статьи. При удалении категории статьи не удалятся, но потеряют привязку к категории.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Отмена</button>
                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Да, удалить</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Авто-генерация slug из title (кириллица → транслит)
    document.addEventListener('DOMContentLoaded', function () {
        const titleInput = document.getElementById('title');
        const slugInput = document.getElementById('slug');
        let slugEdited = false;

        // Если пользователь меняет slug вручную — отключаем авто-генерацию
        slugInput.addEventListener('input', function () {
            slugEdited = true;
        });

        titleInput.addEventListener('input', function () {
            if (slugEdited) return;
            
            let text = titleInput.value.trim();
            
            // Простая транслитерация кириллицы
            const translit = {
                'а':'a','б':'b','в':'v','г':'g','д':'d','е':'e','ё':'yo','ж':'zh','з':'z',
                'и':'i','й':'y','к':'k','л':'l','м':'m','н':'n','о':'o','п':'p','р':'r',
                'с':'s','т':'t','у':'u','ф':'f','х':'h','ц':'ts','ч':'ch','ш':'sh','щ':'sch',
                'ъ':'','ы':'y','ь':'','э':'e','ю':'yu','я':'ya',' ':'-','_':'-'
            };
            
            let slug = text.toLowerCase().split('').map(char => translit[char] || char).join('');
            slug = slug.replace(/[^a-z0-9\-]/g, '').replace(/\-+/g, '-').replace(/^\-+|\-+$/g, '');
            
            slugInput.value = slug;
        });
    });
</script>
@endpush