@extends('layouts.app')

@section('title', 'Вход — БыстроЕм')

@section('content')
<h1 class="fw-bold text-white mb-2 fs-32">Вкусно, быстро, по-домашнему</h1>
<p class="text-secondary mb-4 fs-14">Войдите, чтобы сохранять адреса, повторять заказы и делиться впечатлениями.</p>
<div class="row g-4 justify-content-center">
    <!-- Левая карточка: Вход и регистрация -->
    <div class="col-lg-6">
        <div class="card-custom p-4 h-100 d-flex flex-column">
            <div class="mb-4">
                <h2 class="fw-bold text-white mb-1 fs-32">Добро пожаловать<br>в БыстроЕм</h2>
                <p class="text-secondary mb-0 fs-14">Ваш любимый ужин — в паре нажатий.</p>
            </div>

            <!-- Переключатель вкладок -->
            <div class="auth-tabs mb-4">
                <label class="auth-tab @if($activeTab === 'login') active-tab @else inactive-tab @endif">
                    <input type="radio" name="auth_tab" value="login" class="d-none" @if($activeTab === 'login') checked @endif onclick="switchAuthTab('login')">
                    Вход
                </label>
                <label class="auth-tab @if($activeTab === 'register') active-tab @else inactive-tab @endif">
                    <input type="radio" name="auth_tab" value="register" class="d-none" @if($activeTab === 'register') checked @endif onclick="switchAuthTab('register')">
                    Регистрация
                </label>
            </div>

            <!-- Форма входа -->
            <form id="login-form" method="POST" action="{{ route('login') }}" @if($activeTab !== 'login') class="d-none" @endif>
                @csrf
                <div class="mb-3">
                    <label class="form-label d-block mb-1 label-muted">Электронная почта</label>
                    <input type="email" name="email" class="form-control form-control-dark @error('email') is-invalid @enderror" placeholder="anna@mail.ru" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label d-block mb-1 label-muted">Пароль</label>
                    <input type="password" name="password" class="form-control form-control-dark @error('password') is-invalid @enderror" placeholder="••••••••••••" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="text-end mt-1 mb-3"><a href="#" class="link-accent">Забыли пароль?</a></div>
                <button type="submit" class="btn btn-accent w-100 btn-auth-accent mb-3">Войти</button>
                <p class="text-secondary fs-12 mb-3">Продолжая, вы соглашаетесь с условиями сервиса и политикой обработки персональных данных.</p>
                <div class="text-start mt-3">
                    <p class="mb-0 text-white fs-13">Нет аккаунта?  <span class="cursor-pointer text-accent" onclick="switchAuthTab('register')">Зарегистрироваться</span></p>
                </div>
            </form>

            <!-- Форма регистрации -->
            <form id="register-form" method="POST" action="{{ route('register') }}" @if($activeTab !== 'register') class="d-none" @endif>
                @csrf
                <div class="mb-3">
                    <label class="form-label d-block mb-1 label-muted">ФИО</label>
                    <input type="text" name="full_name" class="form-control form-control-dark @error('full_name') is-invalid @enderror" placeholder="Иванов Иван Иванович" required>
                    @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label d-block mb-1 label-muted">Электронная почта</label>
                    <input type="email" name="email" class="form-control form-control-dark @error('email') is-invalid @enderror" placeholder="anna@mail.ru" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label d-block mb-1 label-muted">Телефон</label>
                    <input type="text" name="phone" class="form-control form-control-dark @error('phone') is-invalid @enderror" placeholder="+7 (___) ___-__-__" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label d-block mb-1 label-muted">Пароль</label>
                    <input type="password" name="password" class="form-control form-control-dark @error('password') is-invalid @enderror" placeholder="••••••••••••" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label d-block mb-1 label-muted">Подтверждение пароля</label>
                    <input type="password" name="password_confirmation" class="form-control form-control-dark @error('password_confirmation') is-invalid @enderror" placeholder="••••••••••••" required>
                    @error('password_confirmation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-accent w-100 mb-3 btn-auth">Зарегистрироваться</button>
            </form>
        </div>
    </div>
    <!-- Правая карточка: Отзывы клиентов о блюде -->
    <div class="col-lg-6">
        <div class="card-custom p-4 h-100 d-flex flex-column">
            <div class="mb-3">
                <h3 class="fw-bold text-white mb-0 fs-24">Отзывы клиентов о блюде</h3>
                <div class="d-flex align-items-center justify-content-between mt-2">
                    <button type="button" class="btn-ghost text-secondary btn-sm" id="dish-prev" aria-label="Предыдущее блюдо">‹</button>
                    <p class="text-secondary mb-0 fs-14 fw-semibold dish-name" id="dish-name">Двойной чизбургер</p>
                    <button type="button" class="btn-ghost text-secondary btn-sm" id="dish-next" aria-label="Следующее блюдо">›</button>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-baseline">
                    <span class="fw-bold text-white fs-56 lh-1">{{ $avgRating }}</span>
                    <span style="color: #FF3126 !important;" class="text-accent fs-25 ms-2 lh-1">★★★★★</span>
                    <span id="reviews-count-text" class="text-secondary fs-12 ms-2 lh-1">из 5 · {{ $reviewsCount }} отзывов</span>
                </div>
                <span style="color: #22C55E !important;" class="text-success fw-medium fs-12">96% рекомендуют</span>
            </div>
            <hr class="border-border-color my-3">
            <h5 class="fw-semibold text-white mb-2 fs-18">Как вам блюдо?</h5>
            <div class="star-rating fs-27 d-inline-flex gap-6 user-select-none cursor-pointer" id="stars">
                <span data-index="0">☆</span><span data-index="1">☆</span><span data-index="2">☆</span><span data-index="3">☆</span><span data-index="4">☆</span>
            </div>
            <input type="hidden" name="rating" id="rating-input" value="0">
            <label class="form-label d-block mb-1 mt-3 label-muted">Ваш отзыв</label>
            <textarea name="review_comment" class="form-control form-control-dark" rows="3" placeholder="Что понравилось? Расскажите о вкусе и доставке."></textarea>
            <button type="button" class="btn btn-accent mt-3 w-50 btn-auth">Опубликовать отзыв</button>
            <div class="mt-5">
                <h5 class="fw-semibold text-white mb-3 fs-18">Отзывы покупателей</h5>
                @if($reviews->count() > 0)
                    @foreach($reviews as $review)
                        <div class="review-item mb-3 pb-3 border-bottom border-border-color">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <span class="fw-semibold text-white fs-14">{{ $review->user->full_name }}</span>
                                <span class="text-secondary fs-11">{{ \Carbon\Carbon::parse($review->created_at)->locale('ru')->translatedFormat('d F Y') }}</span>
                            </div>
                            <div class="text-accent fs-14">{{ str_repeat('★', $review->rating) . str_repeat('☆', 5 - $review->rating) }}</div>
                            <p class="text-secondary mb-0 fs-13">{{ $review->comment }}</p>
                        </div>
                    @endforeach
                @else
                    <p class="text-secondary">Пока нет отзывов</p>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>window.dishesData = @json($dishesWithReviews);</script>
    <script src="{{ asset('js/auth.js') }}"></script>
@endpush
@endsection