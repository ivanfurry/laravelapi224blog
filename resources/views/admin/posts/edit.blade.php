@extends('admin.layouts.layout')

@section('title', 'Редактирование: ' . $post->title)

@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>✏️ Редактирование статьи</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Админ-панель</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.posts.index') }}">Статьи</a></li>
                    <li class="breadcrumb-item active">{{ Str::limit($post->title, 30) }}</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-9">
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Изменение: {{ $post->title }}</h3>
                    </div>

                    <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="card-body">
                            {{-- Заголовок --}}
                            <div class="form-group">
                                <label for="title">Заголовок <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="title" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       id="title" 
                                       value="{{ old('title', $post->title) }}"
                                       required
                                       autofocus>
                                @error('title')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Slug --}}
                            <div class="form-group">
                                <label for="slug">Slug (URL) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">{{ url('/article') }}/</span>
                                    </div>
                                    <input type="text" 
                                           name="slug" 
                                           class="form-control @error('slug') is-invalid @enderror" 
                                           id="slug" 
                                           value="{{ old('slug', $post->slug) }}"
                                           required>
                                </div>
                                @error('slug')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Категория --}}
                            <div class="form-group">
                                <label for="category_id">Категория <span class="text-danger">*</span></label>
                                <select name="category_id" 
                                        class="form-control @error('category_id') is-invalid @enderror" 
                                        id="category_id"
                                        required>
                                    <option value="">Выберите категорию</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id', $post->category_id) == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Теги --}}
                            <div class="form-group">
                                <label for="tags">Теги</label>
                                <select name="tags[]" 
                                        class="form-control select2" 
                                        id="tags"
                                        multiple="multiple">
                                    @foreach($tags as $id => $name)
                                        <option value="{{ $id }}" {{ in_array($id, old('tags', $post->tags->pluck('id')->toArray() ?? [])) ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Описание --}}
                            <div class="form-group">
                                <label for="description">Краткое описание (анонс)</label>
                                <textarea name="description" 
                                          class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          rows="3">{{ old('description', $post->description) }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Контент --}}
                            <div class="form-group">
                                <label for="content">Текст статьи <span class="text-danger">*</span></label>
                                <textarea name="content" 
                                          class="form-control @error('content') is-invalid @enderror" 
                                          id="content" 
                                          rows="10"
                                          required>{{ old('content', $post->content) }}</textarea>
                                @error('content')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Изображение --}}
                            <div class="form-group">
                                <label for="image">Изображение статьи</label>
                                @if($post->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $post->image) }}" 
                                             alt="Текущее изображение" 
                                             class="img-thumbnail" 
                                             style="max-width: 200px;">
                                        <br>
                                        <small class="text-muted">Текущее изображение. Загрузите новое, чтобы заменить.</small>
                                    </div>
                                @endif
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" 
                                               name="image" 
                                               class="custom-file-input @error('image') is-invalid @enderror" 
                                               id="image"
                                               accept="image/*">
                                        <label class="custom-file-label" for="image">Выберите файл</label>
                                    </div>
                                </div>
                                @error('image')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Информация о посте --}}
                            <div class="form-group">
                                <label>Информация</label>
                                <div class="form-control-plaintext">
                                    <small class="text-muted">
                                        <strong>ID:</strong> {{ $post->id }}<br>
                                        <strong>Просмотры:</strong> {{ $post->views }}<br>
                                        <strong>Создана:</strong> {{ $post->created_at->format('d.m.Y H:i') }}<br>
                                        <strong>Обновлена:</strong> {{ $post->updated_at->format('d.m.Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Сохранить изменения
                            </button>
                            <a href="{{ route('admin.posts.index') }}" class="btn btn-default">
                                <i class="fas fa-arrow-left"></i> Отмена
                            </a>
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
            <div class="col-md-3">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">💡 Подсказка</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <strong>⚠️ Внимание:</strong><br>
                                Изменение slug может привести к неработающим ссылкам, если на статью уже есть внешние ссылки.
                            </li>
                            <li class="mb-2">
                                <strong>SEO:</strong><br>
                                Используйте ключевые слова в заголовке и описании для лучшего поиска.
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
                        <a href="{{ route('posts.single', $post->slug) }}" 
                           class="btn btn-success btn-block mb-2" 
                           target="_blank">
                            <i class="fas fa-external-link-alt"></i> Посмотреть на сайте
                        </a>
                        <a href="{{ route('admin.posts.index') }}?category_id={{ $post->category_id }}" 
                           class="btn btn-primary btn-block">
                            <i class="fas fa-list"></i> Статьи этой категории
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Модальное окно удаления --}}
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
                <p>Вы действительно хотите удалить статью <strong>"{{ $post->title }}"</strong>?</p>
                <div class="alert alert-warning">
                    <strong>⚠️ Внимание!</strong><br>
                    Это действие нельзя отменить. Статья будет удалена безвозвратно.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Отмена</button>
                <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Да, удалить</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2/css/select2.min.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/admin/plugins/select2/js/select2.full.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({ theme: 'bootstrap4', placeholder: 'Выберите теги', allowClear: true });
    });

    $('#image').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName);
    });
</script>
@endpush