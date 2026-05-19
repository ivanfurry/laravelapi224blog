@extends('admin.layouts.layout')

@section('title', 'Создание статьи')

@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>✍️ Создание статьи</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Админ-панель</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.posts.index') }}">Статьи</a></li>
                    <li class="breadcrumb-item active">Создание</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-9">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Новая статья</h3>
                    </div>

                    <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="card-body">
                            {{-- Заголовок --}}
                            <div class="form-group">
                                <label for="title">Заголовок <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="title" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       id="title" 
                                       placeholder="Введите заголовок статьи" 
                                       value="{{ old('title') }}"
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
                                           placeholder="slug-stati" 
                                           value="{{ old('slug') }}"
                                           required>
                                </div>
                                @error('slug')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">
                                    Уникальный идентификатор в URL. Генерируется автоматически из заголовка.
                                </small>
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
                                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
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
                                        multiple="multiple"
                                        data-placeholder="Выберите теги">
                                    @foreach($tags as $id => $name)
                                        <option value="{{ $id }}" {{ in_array($id, old('tags', [])) ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">
                                    Удерживайте Ctrl (Cmd) для выбора нескольких тегов
                                </small>
                            </div>

                            {{-- Описание --}}
                            <div class="form-group">
                                <label for="description">Краткое описание (анонс)</label>
                                <textarea name="description" 
                                          class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          rows="3"
                                          placeholder="Краткое описание для превью">{{ old('description') }}</textarea>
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
                                          required>{{ old('content') }}</textarea>
                                @error('content')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Изображение --}}
                            <div class="form-group">
                                <label for="image">Изображение статьи</label>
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
                                <small class="form-text text-muted">
                                    Рекомендуемый размер: 1200×630 px. Форматы: JPG, PNG, WebP. Макс. 2 МБ.
                                </small>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Опубликовать статью
                            </button>
                            <a href="{{ route('admin.posts.index') }}" class="btn btn-default">
                                <i class="fas fa-arrow-left"></i> Отмена
                            </a>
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
                                <strong>Заголовок</strong> — основной заголовок статьи (H1).
                            </li>
                            <li class="mb-2">
                                <strong>Slug</strong> — часть URL, должна быть уникальной.
                            </li>
                            <li class="mb-2">
                                <strong>Категория</strong> — обязательное поле для группировки.
                            </li>
                            <li class="mb-2">
                                <strong>Теги</strong> — дополнительные ключевые слова для поиска.
                            </li>
                            <li class="mb-2">
                                <strong>Описание</strong> — краткий анонс для ленты и соцсетей.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<!-- Select2 -->
<link rel="stylesheet" href="{{ asset('assets/admin/plugins/select2/css/select2.min.css') }}">
@endpush

@push('scripts')
<!-- Select2 -->
<script src="{{ asset('assets/admin/plugins/select2/js/select2.full.min.js') }}"></script>
<script>
    // Инициализация Select2 для тегов
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'bootstrap4',
            placeholder: 'Выберите теги',
            allowClear: true
        });
    });

    // Обновление названия файла при выборе
    $('#image').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName);
    });

    // Авто-генерация slug из title
    document.addEventListener('DOMContentLoaded', function () {
        const titleInput = document.getElementById('title');
        const slugInput = document.getElementById('slug');
        let slugEdited = false;

        slugInput.addEventListener('input', () => slugEdited = true);

        titleInput.addEventListener('input', function () {
            if (slugEdited) return;
            
            let text = titleInput.value.trim();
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