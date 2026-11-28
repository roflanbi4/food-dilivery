@extends('layouts.app')

@section('title', 'Админ-панель — БыстроЕм')

@section('content')
<div class="container-fluid px-0">
    <div class="row g-4">

        <!-- Управление пользователями и ролями -->
        <div class="col-12 mb-4">
            <h2 class="mb-4 fw-bold text-white">Управление пользователями и ролями</h2>

            <div class="card-custom p-3 table-responsive">
                <table class="table table-dark align-middle mb-0" style="--bs-table-bg: #1C1C1F; --bs-table-border-color: #2C2C30;">
                    <thead>
                        <tr>
                            <th>ФИО</th>
                            <th>Email</th>
                            <th>Телефон</th>
                            <th>Роль</th>
                            <th>Активен</th>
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
                                        <button type="submit" class="btn btn-accent btn-sm">Сохранить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Управление справочниками (Категории и блюда) -->
        <div class="col-12 mt-4">
            <h2 class="mb-4 fw-bold text-white">Управление справочниками (Категории и блюда)</h2>

            <div class="row g-4">

                <!-- Категории -->
                <div class="col-md-6">
                    <div class="card-custom p-4 h-100">
                        <h5 class="fw-bold text-white mb-3">Категории</h5>

                        <div class="mb-4">
                            <form action="{{ route('admin.categories.store') }}" method="POST" class="d-flex flex-column gap-2">
                                @csrf
                                <input type="text" name="name" placeholder="Название категории" class="form-control form-control-dark" required>
                                <input type="number" name="sort_order" placeholder="Порядок сортировки" class="form-control form-control-dark">
                                <button type="submit" class="btn btn-accent">Добавить категорию</button>
                            </form>
                        </div>

                        <ul class="list-group">
                            @foreach ($categories as $category)
                                <li class="list-group-item text-white" style="background-color: #121214; border-color: #2C2C30;">
                                    {{ $category->name }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Блюда -->
                <div class="col-md-6">
                    <div class="card-custom p-4 h-100">
                        <h5 class="fw-bold text-white mb-3">Добавить блюдо в меню</h5>

                        <form action="{{ route('admin.dishes.store') }}" method="POST" class="d-flex flex-column gap-2">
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
                            <button type="submit" class="btn btn-accent">Добавить блюдо</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
