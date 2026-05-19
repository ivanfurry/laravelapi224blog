@extends('admin.layouts.layout')

@section('title', 'Создание тега')

@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>🏷️ Создание тега</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Админ-панель</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.tags.index') }}">Теги</a></li>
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
                        <h3 class="card-title">Новый тег</h3>
                    </div>

                    <form action="{{ route('admin.tags.store') }}" method="POST">
                        @csrf

                        <div class="card-body">
                            {{-- Название тега --}}
                            <div class="form-group">
                                <label for="name">Название <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="name" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       placeholder="Введите название тега" 
                                       value="{{ old('name') }}"
                                       required
                                       autofocus>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Slug (автоматическая генерация) --}}
                            <div class="form-group">
                                <label for="slug">Slug (URL) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">{{ url('/tag') }}/</span>
                                    </div>
                                    <input type="text" 
                                           name="slug" 
                                           class="form-control @error('slug') is-invalid @enderror" 
                                           id="slug" 
                                           placeholder="slug-tega" 
                                           value="{{ old('slug') }}"
                                           required>
                                </div>
                                @error('slug')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">
                                    Уникальный идентификатор. Генерируется автоматически из названия.
                                </small>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Создать тег
                            </button>
                            <a href="{{ route('admin.tags.index') }}" class="btn btn-default">
                                <i class="fas fa-arrow-left"></i> Отмена
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Авто-генерация slug
    document.addEventListener('DOMContentLoaded', function () {
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        let slugEdited = false;

        slugInput.addEventListener('input', () => slugEdited = true);

        nameInput.addEventListener('input', function () {
            if (slugEdited) return;
            let text = nameInput.value.trim();
            const translit = { 'а':'a','б':'b','в':'v','г':'g','д':'d','е':'e','ё':'yo','ж':'zh','з':'z','и':'i','й':'y','к':'k','л':'l','м':'m','н':'n','о':'o','п':'p','р':'r','с':'s','т':'t','у':'u','ф':'f','х':'h','ц':'ts','ч':'ch','ш':'sh','щ':'sch','ъ':'','ы':'y','ь':'','э':'e','ю':'yu','я':'ya',' ':'-','_':'-' };
            let slug = text.toLowerCase().split('').map(char => translit[char] || char).join('');
            slug = slug.replace(/[^a-z0-9\-]/g, '').replace(/\-+/g, '-').replace(/^\-+|\-+$/g, '');
            slugInput.value = slug;
        });
    });
</script>
@endpush