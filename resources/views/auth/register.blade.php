@extends('layouts.app')

@section('title', 'Регистрация — БыстроЕм')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card card-custom">
            <div class="card-body p-4 p-md-5">
                <h3 class="text-center mb-4">Регистрация</h3>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="full_name" class="form-label">ФИО</label>
                        <input type="text" name="full_name" id="full_name" class="form-control form-control-dark @error('full_name') is-invalid @enderror" placeholder="Иванов Иван Иванович" required>
                        @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control form-control-dark @error('email') is-invalid @enderror" placeholder="email@example.com" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Телефон</label>
                        <input type="text" name="phone" id="phone" class="form-control form-control-dark @error('phone') is-invalid @enderror" placeholder="+7 (999) 000-00-00" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Пароль</label>
                        <input type="password" name="password" id="password" class="form-control form-control-dark @error('password') is-invalid @enderror" placeholder="Пароль" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Повтор пароля</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-dark @error('password_confirmation') is-invalid @enderror" placeholder="Повторите пароль" required>
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-accent w-100">Зарегистрироваться</button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-secondary">Уже есть аккаунт? <a href="{{ route('login') }}" class="text-accent">Войти</a></small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection