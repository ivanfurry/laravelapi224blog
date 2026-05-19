@extends('layouts.auth')

@section('title', 'Регистрация')

@section('content')
<div class="register-box">
  <div class="register-logo">
    <a href="#"><b>Markedia</b> Blog</a>
  </div>

  <div class="card">
    <div class="card-body register-card-body">
      <p class="login-box-msg">Регистрация нового пользователя</p>

      <form action="{{ route('register.store') }}" method="post">
        @csrf

        {{-- Успешная регистрация --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Ошибки валидации --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="input-group mb-3">
          <input type="text" 
                 class="form-control @error('name') is-invalid @enderror" 
                 placeholder="Имя" 
                 name="name" 
                 value="{{ old('name') }}"
                 required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
          @error('name')
             <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        <div class="input-group mb-3">
          <input type="email" 
                 class="form-control @error('email') is-invalid @enderror" 
                 placeholder="Email" 
                 name="email" 
                 value="{{ old('email') }}"
                 required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
          @error('email')
             <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        <div class="input-group mb-3">
          <input type="password" 
                 class="form-control @error('password') is-invalid @enderror" 
                 placeholder="Пароль" 
                 name="password"
                 required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
          @error('password')
             <span class="invalid-feedback">{{ $message }}</span>
          @enderror
        </div>

        <div class="input-group mb-3">
          <input type="password" 
                 class="form-control" 
                 placeholder="Повторите пароль" 
                 name="password_confirmation"
                 required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">Зарегистрироваться</button>
          </div>
        </div>
      </form>

      <a href="{{ route('login.create') }}" class="text-center">У меня уже есть аккаунт</a>
    </div>
    <!-- /.form-box -->
  </div><!-- /.card -->
</div>
<!-- /.register-box -->
@endsection