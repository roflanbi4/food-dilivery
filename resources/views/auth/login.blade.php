@extends('layouts.app')

@section('title', 'Вход — БыстроЕм')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card card-custom">
            <div class="card-body p-4 p-md-5">
                <h3 class="text-center mb-4">Вход в систему</h3>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control form-control-dark @error('email') is-invalid @enderror" placeholder="email@example.com" required>
                        @error('email')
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

                    <button type="submit" class="btn btn-accent w-100">Войти</button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-secondary">Нет аккаунта? <a href="{{ route('register.form') }}" class="text-accent">Зарегистрироваться</a></small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection