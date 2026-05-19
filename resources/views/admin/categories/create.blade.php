@extends('admin.layouts.layout')

@section('title', 'Создание категории')

@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>📂 Создание категории</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.index') }}">Админ-панель</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.categories.index') }}">Категории</a>
                    </li>
                    <li class="breadcrumb-item active">Создание</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Новая категория</h3>
                    </div>

                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf

                        <div class="card-body">
                            {{-- Название категории --}}
                            <div class="form-group">
                                <label for="title">Название <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="title" 
                                       class="form-control @error('title') is-invalid @enderror" 
                                       id="title" 
                                       placeholder="Введите название категории" 
                                       value="{{ old('title') }}"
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
                                           value="{{ old('slug') }}"
                                           required>
                                </div>
                                @error('slug')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">
                                    Уникальный идентификатор в URL. Генерируется автоматически из названия.
                                </small>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Создать категорию
                            </button>
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-default">
                                <i class="fas fa-arrow-left"></i> Отмена
                            </a>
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
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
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