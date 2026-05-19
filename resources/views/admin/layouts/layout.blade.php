<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Админ-панель') | Markedia</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/admin/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="{{ asset('assets/admin/dist/css/adminlte.min.css') }}">
    <!-- Custom styles -->
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- Navbar --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('home') }}" class="nav-link" target="_blank">
                    <i class="fas fa-external-link-alt"></i> На сайт
                </a>
            </li>
        </ul>

{{-- В правом верхнем углу навбара --}}
<ul class="navbar-nav ml-auto">
    @auth
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <i class="fas fa-user-circle fa-2x"></i>
                <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <li class="user-header bg-primary">
                    <p>
                        {{ Auth::user()->name }}
                        @if(Auth::user()->created_at)
                            <small>Зашёл: {{ Auth::user()->created_at->format('d.m.Y') }}</small>
                        @endif
                    </p>
                </li>
                <li class="user-footer">
                    @if(Auth::user()->is_admin)
                        <a href="{{ route('admin.index') }}" class="btn btn-default btn-flat">
                            <i class="fas fa-cog"></i> Настройки
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-default btn-flat float-right">
                            <i class="fas fa-sign-out-alt"></i> Выйти
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    @else
        <li class="nav-item">
            <a class="nav-link" href="{{ route('login.create') }}">
                <i class="fas fa-sign-in-alt"></i> Войти
            </a>
        </li>
    @endauth
</ul>

    {{-- 2. Если пользователь ГОСТЬ (не вошёл) --}}
    @guest
        <li class="nav-item">
            <a class="nav-link" href="{{ route('login.create') }}">
                <i class="fas fa-sign-in-alt"></i> Войти
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('register.create') }}">
                <i class="fas fa-user-plus"></i> Регистрация
            </a>
        </li>
    @endguest

</ul>
    {{-- /.navbar --}}

    {{-- Main Sidebar --}}
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="{{ route('admin.index') }}" class="brand-link">
            <img src="{{ asset('assets/admin/dist/img/AdminLTELogo.png') }}" 
                 alt="AdminLTE Logo" 
                 class="brand-image img-circle elevation-3" 
                 style="opacity: .8">
            <span class="brand-text font-weight-light">Markedia Admin</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- SidebarSearch Form (опционально) -->
            <div class="form-inline mt-2">
                <div class="input-group" data-widget="sidebar-search">
                    <input class="form-control form-control-sidebar" type="search" placeholder="Поиск..." aria-label="Search">
                    <div class="input-group-append">
                        <button class="btn btn-sidebar">
                            <i class="fas fa-search fa-fw"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    
                    {{-- Дашборд --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.index') }}" 
                           class="nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Дашборд</p>
                        </a>
                    </li>

                    {{-- Категории --}}
                    <li class="nav-item has-treeview {{ request()->routeIs('admin.categories.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-folder-open"></i>
                            <p>
                                Категории
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.categories.index') }}" 
                                   class="nav-link {{ request()->routeIs('admin.categories.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Список</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.categories.create') }}" 
                                   class="nav-link {{ request()->routeIs('admin.categories.create') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Создать</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Теги --}}
                    <li class="nav-item has-treeview {{ request()->routeIs('admin.tags.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.tags.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>
                                Теги
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.tags.index') }}" 
                                   class="nav-link {{ request()->routeIs('admin.tags.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Список</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.tags.create') }}" 
                                   class="nav-link {{ request()->routeIs('admin.tags.create') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Создать</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Статьи --}}
                    <li class="nav-item has-treeview {{ request()->routeIs('admin.posts.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-newspaper"></i>
                            <p>
                                Статьи
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.posts.index') }}" 
                                   class="nav-link {{ request()->routeIs('admin.posts.index') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Список</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.posts.create') }}" 
                                   class="nav-link {{ request()->routeIs('admin.posts.create') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Создать</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Разделитель --}}
                    <li class="nav-header mt-3">НАСТРОЙКИ</li>

                    {{-- Выход --}}
                    <li class="nav-item">
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link text-left w-100 text-danger">
                                <i class="nav-icon fas fa-sign-out-alt"></i>
                                <p>Выйти</p>
                            </button>
                        </form>
                    </li>

                </ul>
            </nav>
            <!-- /.sidebar-menu -->
        </div>
        <!-- /.sidebar -->
    </aside>

    {{-- Content Wrapper --}}
    <div class="content-wrapper">
        {{-- Опциональный заголовок страницы --}}
        @yield('page-header')
        
        {{-- Основной контент --}}
        @yield('content')
    </div>
    {{-- /.content-wrapper --}}

    {{-- Footer --}}
    <footer class="main-footer">
        <div class="float-right d-none d-sm-inline">
            <strong>Markedia</strong> Blog CMS
        </div>
        <strong>Copyright &copy; {{ date('Y') }} <a href="#">Markedia</a>.</strong> Все права защищены.
    </footer>

    {{-- Control Sidebar (опционально) --}}
    <aside class="control-sidebar control-sidebar-dark">
    </aside>

</div>
{{-- ./wrapper --}}

<!-- jQuery -->
<script src="{{ asset('assets/admin/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('assets/admin/dist/js/adminlte.min.js') }}"></script>
<!-- Custom scripts -->
@stack('scripts')

<script>
    // CSRF token для AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>

</body>
</html>