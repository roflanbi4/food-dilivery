<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'БыстроЕм')</title>

    <!-- Inter font (Google Fonts) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom dark theme CSS (modular) -->
    <link href="{{ asset('css/variables.css') }}" rel="stylesheet">
    <link href="{{ asset('css/utilities.css') }}" rel="stylesheet">
    <link href="{{ asset('css/components.css') }}" rel="stylesheet">
    <link href="{{ asset('css/layout.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="bg-dark">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="/">
                <img src="{{ asset('images/logo.svg') }}" alt="БыстроЕм" class="logo-img" />
                <span class="logo-accent fs-4 ms-2">БыстроЕм</span>
            </a>
            <!-- Address block -->
            <div class="d-flex flex-column me-3 mb-2 mb-lg-0">
                <span class="small fw-semibold">г. Тюмень, ул. Ленина, 25</span>
                <span class="text-secondary fs-11">Доставим за 25 минут</span>
            </div>
            <!-- Search (center) -->
            <form action="/" method="GET" class="d-none d-lg-flex mx-auto banner-search">
                <input type="text" name="search" class="form-control form-control-dark" placeholder="Найти любимое блюдо" value="{{ request('search') }}">
            </form>
            <div class="collapse navbar-collapse">
                @auth
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        @if (Auth::user()->role->code === 'client')
                            <li class="nav-item"><a class="nav-link" href="/">Меню</a></li>
                            <li class="nav-item"><a class="nav-link" href="/profile">Личный кабинет</a></li>
                        @elseif (Auth::user()->role->code === 'manager')
                            <li class="nav-item"><a class="nav-link" href="/manager">Заказы</a></li>
                        @elseif (Auth::user()->role->code === 'courier')
                            <li class="nav-item"><a class="nav-link" href="/courier">Мои доставки</a></li>
                        @elseif (Auth::user()->role->code === 'admin')
                            <li class="nav-item"><a class="nav-link" href="/admin">Админ-панель</a></li>
                        @endif
                    </ul>
                    <div class="d-flex align-items-center gap-3 ms-auto">
                        <span class="text-secondary small">{{ Auth::user()->full_name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-dark-outline btn-sm">Выйти</button>
                        </form>
                    </div>
                @else
                    <div class="d-flex gap-2 ms-auto">
                        <a href="{{ route('login') }}" class="btn btn-dark-outline btn-sm">Войти</a>
                        <a href="{{ route('register.form') }}" class="btn btn-accent btn-sm">Регистрация</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Flash messages -->
    <main class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-flash alert-dismissible fade show mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-flash alert-danger alert-dismissible fade show mb-4" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom app JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>