@extends('layouts.app')

@section('title', 'Админ-панель — БыстроЕм')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="container-fluid px-0">
    <div class="row g-4">

        <!-- ЛЕВЫЙ САЙДБАР: навигация админки -->
        <div class="col-lg-3">
            <div class="card-custom p-3 d-flex flex-column justify-content-between h-100">

                <!-- Верхний блок: заголовок + вкладки -->
                <div>
                    <h6 class="fw-semibold text-uppercase mb-4 fs-11 text-secondary ls-05">АДМИНИСТРИРОВАНИЕ</h6>

                    <nav class="nav-pills flex-column gap-2">
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start bg-accent text-white active-tab" onclick="return switchAdminTab('users', this)">
                            <span class="text-white">Пользователи и роли</span>
                        </a>
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start text-secondary" onclick="return switchAdminTab('references', this)">
                            <span class="text-secondary">Справочники системы</span>
                        </a>
                    </nav>
                </div>

                <!-- Нижний блок: состояние ресторана -->
                <div class="mt-5 pt-4 border-top border-border-color">
                    <div class="card-custom p-3 bg-dark-surface rounded-12">
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge badge-soft-success">● Ресторан открыт</span>
                        </div>
                        <p class="text-secondary mb-1 fs-13">Ежедневно 10:00–23:00</p>
                        <p class="text-secondary mb-0 fs-13">Тюмень, ул. Республики, 12</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ПРАВАЯ ОБЛАСТЬ: основной контент -->
        <div class="col-lg-9">

            <!-- Вкладка 1: Пользователи и роли -->
            <div id="admin-tab-users" class="admin-tab-content">
                <!-- Шапка контента -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h1 class="fw-bold text-white mb-1 fs-24">Пользователи и роли</h1>
                            <p class="mb-0 text-secondary fs-14">Управление доступом сотрудников и статусами учётных записей.</p>
                        </div>
                        <span class="badge badge-soft-success">● Обновлено только что</span>
                    </div>
                </div>

                <!-- Таблица пользователей -->
                <div class="card-custom p-4 mb-4 table-responsive">
                    <table class="table table-dark align-middle mb-0 table-dashboard">
                        <thead>
                            <tr>
                                <th>ФИО</th>
                                <th>Эл. почта</th>
                                <th>Телефон</th>
                                <th>Роль</th>
                                <th>Статус</th>
                                <th>Действие</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->full_name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone }}</td>
                                <td>
                                    <select name="role_id" form="user-form-{{ $user->user_id }}" class="form-select form-select-sm form-control-dark">
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->role_id }}" {{ $user->role_id == $role->role_id ? 'selected' : '' }}>{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="checkbox" name="is_active" form="user-form-{{ $user->user_id }}" {{ $user->is_active ? 'checked' : '' }} class="form-check-input bg-success">
                                </td>
                                <td>
                                    <form id="user-form-{{ $user->user_id }}" action="{{ route('admin.users.update', $user->user_id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-accent btn-sm w-100">Сохранить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            </div>

            <!-- Вкладка 2: Справочники системы -->
            <div id="admin-tab-references" class="admin-tab-content d-none">
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h1 class="fw-bold text-white mb-1 fs-24">Справочники системы</h1>
                            <p class="mb-0 text-secondary fs-14">Управление категориями и меню ресторана.</p>
                        </div>
                        <span class="badge badge-soft-success">● Обновлено только что</span>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card-custom p-4 h-100">
                            <h5 class="fw-bold text-white mb-3">Категории</h5>

                            <form action="{{ route('admin.categories.store') }}" method="POST" class="d-flex flex-column gap-2 mb-4">
                                @csrf
                                <input type="text" name="name" placeholder="Название категории" class="form-control form-control-dark" required>
                                <input type="number" name="sort_order" placeholder="Порядок сортировки" class="form-control form-control-dark">
                                <button type="submit" class="btn btn-accent">Добавить категорию</button>
                            </form>

                            <ul class="list-group">
                                @foreach ($categories as $category)
                                    <li class="list-group-item text-white bg-dark-surface border-border-color">
                                        {{ $category->name }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card-custom p-4 h-100">
                            <h5 class="fw-bold text-white mb-3">Добавить блюдо в меню</h5>

                            <form action="{{ route('admin.dishes.store') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-2">
                                @csrf
                                <select name="category_id" class="form-select form-select-dark">
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->category_id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="name" placeholder="Название блюда" class="form-control form-control-dark" required>
                                <input type="text" name="description" placeholder="Описание (необязательно)" class="form-control form-control-dark">
                                <input type="number" name="price" placeholder="Цена" class="form-control form-control-dark" min="1" required>
                                <input type="number" name="weight_g" placeholder="Вес в граммах (необязательно)" class="form-control form-control-dark">
                                <div>
                                    <label for="dish_image" class="form-label small mb-1 label-muted">Фотография блюда (необязательно)</label>
                                    <input type="file" id="dish_image" name="image" accept="image/*" class="form-control form-control-dark">
                                </div>
                                <button type="submit" class="btn btn-accent">Добавить блюдо</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script src="{{ asset('js/admin.js') }}"></script>
@endpush
@endsection
