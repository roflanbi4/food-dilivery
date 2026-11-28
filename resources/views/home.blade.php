<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>БыстроЕм</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h1 class="mb-4">БыстроЕм</h1>
    <p class="mb-3">Главная страница (заглушка).</p>
    <div class="d-flex gap-2 flex-wrap">
        <a href="/login" class="btn btn-primary">Вход / Регистрация</a>
        @auth
            <form method="POST" action="/logout" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-secondary">Выйти ({{ Auth::user()->full_name }})</button>
            </form>
            <a href="/profile" class="btn btn-outline-success">Профиль</a>
            <a href="/manager" class="btn btn-outline-warning">Менеджер</a>
            <a href="/courier" class="btn btn-outline-info">Курьер</a>
            <a href="/admin" class="btn btn-outline-danger">Админ</a>
        @endauth
    </div>
</div>
</body>
</html>
