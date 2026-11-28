<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register.form');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/profile', function () {
    return 'Профиль клиента (доступен только клиенту)';
})->middleware(['auth', 'role:client']);

Route::get('/manager', function () {
    return 'Кабинет менеджера';
})->middleware(['auth', 'role:manager']);

Route::get('/courier', function () {
    return 'Кабинет курьера';
})->middleware(['auth', 'role:courier']);

Route::get('/admin', function () {
    return 'Админ-панель';
})->middleware(['auth', 'role:admin']);
