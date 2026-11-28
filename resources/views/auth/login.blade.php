@extends('layouts.app')

@section('title', 'Вход — БыстроЕм')

@section('content')
<h1 class="fw-bold text-white mb-2" style="font-size: 32px;">Вкусно, быстро, по-домашнему</h1>
<p class="text-secondary mb-4" style="font-size: 14px;">Войдите, чтобы сохранять адреса, повторять заказы и делиться впечатлениями.</p>
<div class="row g-4 justify-content-center">
    <!-- Левая карточка: Вход и регистрация -->
    <div class="col-lg-6">
        <div class="card-custom p-4 h-100 d-flex flex-column">
            <div class="mb-4">
                <h2 class="fw-bold text-white mb-1" style="font-size: 32px;">Добро пожаловать<br>в БыстроЕм</h2>
                <p class="text-secondary mb-0" style="font-size: 14px;">Ваш любимый ужин — в паре нажатий.</p>
            </div>

            <!-- Переключатель вкладок -->
            <div class="mb-4" style="background-color: #121214; border-radius: 12px; padding: 4px; display: flex; gap: 4px;">
                <label class="auth-tab flex-fill cursor-pointer position-relative
                    @if($activeTab === 'login') active-tab
                    @else inactive-tab
                    @endif" style="flex: 1; text-align: center; padding: 10px 0; border-radius: 9px; border: none; font-weight: 600; font-size: 13px;">
                    <input type="radio" name="auth_tab" value="login" class="d-none"
                        @if($activeTab === 'login') checked @endif
                        onclick="switchAuthTab('login')">
                    Вход
                </label>
                <label class="auth-tab flex-fill cursor-pointer position-relative
                    @if($activeTab === 'register') active-tab
                    @else inactive-tab
                    @endif" style="flex: 1; text-align: center; padding: 10px 0; border-radius: 9px; border: none; font-weight: 600; font-size: 13px;">
                    <input type="radio" name="auth_tab" value="register" class="d-none"
                        @if($activeTab === 'register') checked @endif
                        onclick="switchAuthTab('register')">
                    Регистрация
                </label>
            </div>

            <!-- Форма входа -->
            <form id="login-form" method="POST" action="{{ route('login') }}" @if($activeTab !== 'login') style="display:none;" @endif>
                @csrf
                <div class="mb-3">
                    <label class="form-label d-block mb-1" style="font-size: 12px; font-weight: 500; color: #9CA3AF;">Электронная почта</label>
                    <input type="email" name="email" class="form-control form-control-dark @error('email') is-invalid @enderror" placeholder="anna@mail.ru" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label d-block mb-1" style="font-size: 12px; font-weight: 500; color: #9CA3AF;">Телефон</label>
                    <input type="text" name="phone" class="form-control form-control-dark @error('phone') is-invalid @enderror" placeholder="+7 (___) ___-__-__">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label d-block mb-1" style="font-size: 12px; font-weight: 500; color: #9CA3AF;">Пароль</label>
                    <input type="password" name="password" class="form-control form-control-dark @error('password') is-invalid @enderror" placeholder="••••••••••••" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="text-end mt-1 mb-3"><a href="#" style="color: #FF3126; font-size: 13px; text-decoration: none;">Забыли пароль?</a></div>
                <button type="submit" class="btn btn-accent w-100 mb-3" style="height: 52px; font-size: 13px; font-weight: 600;">Войти</button>
                <div class="text-start small" style="color: #9CA3AF; font-size: 12px;">
                    <span style="color: #9CA3AF !important; font-size: 12px;">Продолжая, вы соглашаетесь с условиями сервиса<br>и политикой обработки персональных данных.</span>
                </div>
                <div class="text-start mt-3">
                    <p class="mb-0" style="color: #FFFFFF; font-size: 13px;">Нет аккаунта?  <span class="cursor-pointer text-accent" onclick="switchAuthTab('register')">Зарегистрироваться</span></p>
                </div>
            </form>

            <!-- Форма регистрации -->
            <form id="register-form" method="POST" action="{{ route('register') }}" @if($activeTab !== 'register') style="display:none;" @endif>
                @csrf
                <div class="mb-3">
                    <label class="form-label d-block mb-1" style="font-size: 12px; font-weight: 500; color: #9CA3AF;">ФИО</label>
                    <input type="text" name="full_name" class="form-control form-control-dark @error('full_name') is-invalid @enderror" placeholder="Иванов Иван Иванович" required>
                    @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label d-block mb-1" style="font-size: 12px; font-weight: 500; color: #9CA3AF;">Электронная почта</label>
                    <input type="email" name="email" class="form-control form-control-dark @error('email') is-invalid @enderror" placeholder="anna@mail.ru" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label d-block mb-1" style="font-size: 12px; font-weight: 500; color: #9CA3AF;">Телефон</label>
                    <input type="text" name="phone" class="form-control form-control-dark @error('phone') is-invalid @enderror" placeholder="+7 (___) ___-__-__" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label d-block mb-1" style="font-size: 12px; font-weight: 500; color: #9CA3AF;">Пароль</label>
                    <input type="password" name="password" class="form-control form-control-dark @error('password') is-invalid @enderror" placeholder="••••••••••••" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label d-block mb-1" style="font-size: 12px; font-weight: 500; color: #9CA3AF;">Подтверждение пароля</label>
                    <input type="password" name="password_confirmation" class="form-control form-control-dark @error('password_confirmation') is-invalid @enderror" placeholder="••••••••••••" required>
                    @error('password_confirmation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-accent w-100 mb-3" style="height: 52px; font-size: 13px; font-weight: 600;">Зарегистрироваться</button>
            </form>
        </div>
    </div>
    <!-- Правая карточка: Отзывы клиентов о блюде -->
    <div class="col-lg-6">
        <div class="card-custom p-4 h-100 d-flex flex-column">
            <div class="mb-3">
                <h3 class="fw-bold text-white mb-0" style="font-size: 24px;">Отзывы клиентов о блюде</h3>
                <p class="text-secondary mb-0" style="font-size: 14px;">Двойной чизбургер</p>
            </div>
            <div class="d-flex align-items-baseline mb-2">
                <span class="fw-bold text-white" style="font-size: 56px; line-height: 1;">{{ $avgRating }}</span>
                <span style="color: #FF3126 !important; font-size: 25px; line-height: 1; margin-left: 8px;">★★★★★</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="text-secondary" style="font-size: 12px;">из 5 · {{ $reviewsCount }} отзывов</span>
                <span style="color: #22C55E !important; font-weight: 500; font-size: 12px;">96% рекомендуют</span>
            </div>
            <hr class="border-border-color my-3">
            <h5 class="fw-semibold text-white mb-2" style="font-size: 18px;">Как вам блюдо?</h5>
            <div class="star-rating" style="font-size: 27px; color: #FF3126; cursor: pointer; display: inline-flex; gap: 6px; user-select: none;" id="stars">
                <span data-index="0">☆</span><span data-index="1">☆</span><span data-index="2">☆</span><span data-index="3">☆</span><span data-index="4">☆</span>
            </div>
            <label class="form-label d-block mb-1 mt-3" style="font-size: 12px; font-weight: 500; color: #9CA3AF;">Ваш отзыв</label>
            <textarea name="review_comment" class="form-control form-control-dark" rows="3" placeholder="Что понравилось? Расскажите о вкусе и доставке."></textarea>
            <button type="button" class="btn btn-accent mt-3 w-50" style="height: 44px; font-size: 13px; font-weight: 600; padding: 10px 16px;">Опубликовать отзыв</button>
            <div class="mt-5">
                <h5 class="fw-semibold text-white mb-3" style="font-size: 18px;">Отзывы покупателей</h5>
                @if($reviews->count() > 0)
                    @foreach($reviews as $review)
                        <div class="review-item mb-3 pb-3 border-bottom border-border-color">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <span class="fw-semibold text-white" style="font-size: 14px;">{{ $review->user->full_name }}</span>
                                <span class="text-secondary" style="font-size: 11px;">{{ \Carbon\Carbon::parse($review->created_at)->locale('ru')->translatedFormat('d F Y') }}</span>
                            </div>
                            <div style="color: #FF3126 !important; font-size: 14px;">{{ str_repeat('★', $review->rating) . str_repeat('☆', 5 - $review->rating) }}</div>
                            <p class="text-secondary mb-0" style="font-size: 13px;">{{ $review->comment }}</p>
                        </div>
                    @endforeach
                @else
                    <p class="text-secondary">Пока нет отзывов</p>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .bg-dark-surface { background-color: #121214 !important; }
    .bg-main-surface { background-color: #1C1C1F !important; }
    .border-border-color { border-color: #2C2C30 !important; }
    .cursor-pointer { cursor: pointer; }
    .rounded-10 { border-radius: 10px !important; }
    .text-success { color: #22C55E !important; }
</style>

<script>
    function switchAuthTab(tab) {
        const loginForm = document.getElementById('login-form');
        const registerForm = document.getElementById('register-form');
        const tabs = document.querySelectorAll('.auth-tab');
        if (tab === 'login') {
            loginForm.style.display = 'block';
            registerForm.style.display = 'none';
            tabs[0].className = 'auth-tab flex-fill cursor-pointer position-relative active-tab';
            tabs[1].className = 'auth-tab flex-fill cursor-pointer position-relative inactive-tab';
        } else {
            loginForm.style.display = 'none';
            registerForm.style.display = 'block';
            tabs[0].className = 'auth-tab flex-fill cursor-pointer position-relative inactive-tab';
            tabs[1].className = 'auth-tab flex-fill cursor-pointer position-relative active-tab';
        }
    }
    const starsContainer = document.getElementById('stars');
    if (starsContainer) {
        const spans = starsContainer.querySelectorAll('span');
        spans.forEach((span, i) => {
            span.onclick = () => {
                spans.forEach((s, j) => { s.textContent = j <= i ? '★' : '☆'; });
            };
            span.onmouseenter = () => {
                spans.forEach((s, j) => { s.textContent = j <= i ? '★' : '☆'; });
            };
        });
        starsContainer.onmouseleave = () => { spans.forEach(s => s.textContent = '☆'); };
    }
</script>
@endsection