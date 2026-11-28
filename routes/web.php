<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ManagerController;
use Illuminate\Support\Facades\Route;


Route::get('/', [MenuController::class, 'index'])->name('menu');

Route::post('/cart/add/{dish}', [CartController::class, 'add'])->middleware(['auth', 'role:client'])->name('cart.add');
Route::post('/cart/update/{item}', [CartController::class, 'update'])->middleware(['auth', 'role:client'])->name('cart.update');
Route::post('/cart/remove/{item}', [CartController::class, 'remove'])->middleware(['auth', 'role:client'])->name('cart.remove');
Route::post('/cart/checkout', [CartController::class, 'checkout'])->middleware(['auth', 'role:client'])->name('cart.checkout');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register.form');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/addresses', [ProfileController::class, 'storeAddress'])->name('profile.addresses.store');
    Route::delete('/profile/addresses/{id}', [ProfileController::class, 'deleteAddress'])->name('profile.addresses.delete');
    Route::post('/profile/orders/{orderId}/review', [ProfileController::class, 'storeReview'])->name('profile.orders.review');
});

Route::middleware(['auth', 'role:manager,admin'])->group(function () {
    Route::get('/manager', [ManagerController::class, 'index'])->name('manager.index');
    Route::post('/manager/orders/{orderId}/update', [ManagerController::class, 'updateOrderStatus'])->name('manager.orders.update');
    Route::post('/manager/dishes/{dishId}/toggle', [ManagerController::class, 'toggleDishAvailability'])->name('manager.dishes.toggle');
});

Route::get('/courier', function () {
    return 'Кабинет курьера';
})->middleware(['auth', 'role:courier']);

Route::get('/admin', function () {
    return 'Админ-панель';
})->middleware(['auth', 'role:admin']);
