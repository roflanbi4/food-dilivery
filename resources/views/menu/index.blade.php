@extends('layouts.app')

@section('title', 'Меню — БыстроЕм')

@section('content')
<div class="container">
    <div class="row g-4">

            <!-- Ошибки валидации -->
            @if ($errors->any())
                <div class="col-12">
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong>Ошибка:</strong>
                        <ul class="mb-0 mt-2 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
                    </div>
                </div>
            @endif


        <!-- ЛЕВАЯ КОЛОНКА: КАТАЛОГ -->
        <div class="col-lg-8">

            <!-- Баннер акций -->
            <div class="banner-promo rounded-16 p-4 mb-4 text-white d-flex align-items-center justify-content-between" style="min-height: 180px; overflow: hidden;">
                <div class="me-4">
                    <h6 class="text-white mb-1 fw-bold small text-uppercase">ВКУСНЫЕ ВЫХОДНЫЕ</h6>
                    <h3 class="mb-1 fw-bold">Скидка до 30%</h3>
                    <p class="mb-1 small opacity-90">Любимые блюда — отличный повод остаться дома.</p>
                    <span class="small opacity-70">Акция выходного дня • До воскресенья</span>
                </div>
                @php
                    $burgerImagePath = public_path('images/dishes/cheeseburger.jpg');
                    $burgerImageSrc = file_exists($burgerImagePath) ? asset('images/dishes/cheeseburger.jpg') : asset('images/dishes/placeholder.svg');
                @endphp
                <div class="ms-auto d-none d-lg-block" style="width: 220px; height: 100%; display: flex; align-items: flex-end;">
                    <img src="{{ $burgerImageSrc }}" alt="Бургер" style="width: 100%; height: auto; max-height: 160px; object-fit: contain; object-position: bottom center;">
                </div>
            </div>

            <!-- Фильтры категорий -->
            <div class="d-flex flex-wrap gap-2 mb-2">
                <form action="/" method="GET" class="d-inline">
                    @csrf
                    <button type="submit" class="btn category-chip {{ request('category_id') === null ? 'active' : '' }}">Все</button>
                </form>
                @foreach ($categories as $category)
                    <form action="/" method="GET" class="d-inline">
                        @csrf
                        <input type="hidden" name="category_id" value="{{ $category->category_id }}">
                        <button type="submit" class="btn category-chip {{ request('category_id') == $category->category_id ? 'active' : '' }}">{{ $category->name }}</button>
                    </form>
                @endforeach
            </div>
            <!-- Section header: Меню на сегодня -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0 fw-bold">Меню на сегодня</h4>
                <span class="text-secondary small">Готовим после заказа · Привезём горячим</span>
            </div>

            <!-- Сетка карточек -->
            <div class="row g-3">
                @foreach ($dishes as $dish)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card card-custom h-100 position-relative overflow-hidden">
                        @php
                            $dishImagePath = public_path('images/' . $dish->image_url);
                            $dishImageSrc = file_exists($dishImagePath) ? asset('images/' . $dish->image_url) : asset('images/dishes/placeholder.svg');
                        @endphp
                        <div class="ratio ratio-4x3 overflow-hidden position-relative">
                            <img src="{{ $dishImageSrc }}" class="card-img-top object-fit-cover" alt="{{ $dish->name }}" style="{{ !$dish->is_available ? 'filter: brightness(0.45);' : '' }}">
                            @if (!$dish->is_available)
                                <div class="dish-unavailable-overlay position-absolute top-50 start-50 translate-middle d-flex align-items-center justify-content-center">
                                    <span class="unavailable-badge">Нет в наличии (Стоп-лист)</span>
                                </div>
                            @endif

                            @php
                                $avgRating = $dish->reviews->isNotEmpty() ? number_format($dish->reviews->avg('rating'), 1) : 0;
                            @endphp
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="rating-badge">★ {{ $avgRating }}</span>
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title fw-semibold mb-1">{{ $dish->name }}</h5>
                            <p class="card-text small text-secondary mb-2">{{ $dish->weight_g }} г · {{ Str::limit($dish->description, 60) }}</p>

                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="fw-bold fs-5">{{ number_format($dish->price, 0, ',', ' ') }} ₽</span>

                                <div class="d-inline">
                                    @if (!Auth::check() || Auth::user()->role->code !== 'client')
                                        <button class="btn btn-accent rounded-10 p-0" style="width:40px;height:40px;" disabled>+</button>
                                    @elseif (!$dish->is_available)
                                        <button class="btn btn-dark-outline rounded-10 p-0" style="width:40px;height:40px;" disabled>+</button>
                                    @else
                                        <form action="{{ route('cart.add', $dish->dish_id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-accent rounded-10 p-0" style="width:40px;height:40px;">+</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

                @if ($dishes->isEmpty())
                    <div class="col-12 text-center text-secondary py-5">Блюда не найдены.</div>
                @endif
            </div>
        </div>
<!-- ПРАВАЯ КОЛОНКА: КОРЗИНА -->
        <div class="col-lg-4">
            @auth
                @if (Auth::user()->role->code === 'client')
                    <div class="card card-custom mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0 fw-bold">Мой заказ</h5>
                                <span class="text-secondary small">{{ $cart ? $cart->items->sum('quantity') : 0 }} блюда</span>
                            </div>

                            @if ($cart && $cart->items->count() > 0)
                                <!-- Список позиций: каждая с собственной формой +/− (не вложенные в checkout-форму!) -->
                                @foreach ($cart->items as $item)
                                    @php
                                        $itemImagePath = public_path('images/' . $item->dish->image_url);
                                        $itemImageSrc = file_exists($itemImagePath) ? asset('images/' . $item->dish->image_url) : asset('images/dishes/placeholder.svg');
                                    @endphp
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <img src="{{ $itemImageSrc }}" alt="{{ $item->dish->name }}" class="rounded-3" style="width:48px;height:48px;object-fit:cover;">
                                        <div class="flex-grow-1" style="min-width:0;">
                                            <div class="fw-semibold small text-truncate-2" style="line-height:1.25;">{{ $item->dish->name }}</div>
                                            <div class="text-secondary small">{{ number_format($item->dish->price, 0, ',', ' ') }} ₽</div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 cart-qty-box">
                                            <form action="{{ route('cart.update', $item->cart_item_id) }}" method="POST" class="d-inline m-0">
                                                @csrf
                                                <input type="hidden" name="action" value="minus">
                                                <button type="submit" class="btn btn-qty">−</button>
                                            </form>
                                            <span class="small fw-semibold">{{ $item->quantity }}</span>
                                            <form action="{{ route('cart.update', $item->cart_item_id) }}" method="POST" class="d-inline m-0">
                                                @csrf
                                                <input type="hidden" name="action" value="plus">
                                                <button type="submit" class="btn btn-qty">+</button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach

                                <!-- Форма оформления заказа -->
                                <form action="{{ route('cart.checkout') }}" method="POST">
                                    @csrf

                                    <!-- Способ оплаты: две крупные кнопки-переключатели -->
                                    <div class="d-flex gap-2 mb-3">
                                        <input type="radio" class="btn-check" name="payment_method" id="payCardOnline" value="card_online" autocomplete="off" checked>
                                        <label class="btn btn-pay w-50" for="payCardOnline">Картой онлайн</label>

                                        <input type="radio" class="btn-check" name="payment_method" id="payCashOnDelivery" value="cash" autocomplete="off">
                                        <label class="btn btn-pay w-50" for="payCashOnDelivery">При получении</label>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-end mb-2 pt-3 border-top">
                                        <span class="text-success small fw-semibold">Доставка бесплатно</span>
                                        <span class="fs-4 fw-bold">{{ $cart->items->sum(fn ($i) => $i->dish->price * $i->quantity) }} ₽</span>
                                    </div>

                                    <label class="form-label small fw-semibold mb-2 d-block">Адрес доставки</label>
                                    @if ($addresses->count() > 0)
                                        <select name="address_id" class="form-select form-select-dark mb-3">
                                            <option value="">Выберите сохранённый адрес</option>
                                            @foreach ($addresses as $address)
                                                <option value="{{ $address->address_id }}">
                                                    {{ $address->city }}, {{ $address->street }}, д.{{ $address->house }}@if($address->flat) кв.{{ $address->flat }}@endif
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        <div class="row g-2 mb-3">
                                            <div class="col-6"><input name="city" class="form-control form-control-dark" placeholder="Город" required></div>
                                            <div class="col-6"><input name="street" class="form-control form-control-dark" placeholder="Улица" required></div>
                                            <div class="col-4"><input name="house" class="form-control form-control-dark" placeholder="Дом" required></div>
                                            <div class="col-4"><input name="flat" class="form-control form-control-dark" placeholder="Кв."></div>
                                        </div>
                                    @endif

                                    <label class="form-label small fw-semibold mb-2 d-block">Комментарий к заказу</label>
                                    <textarea name="comment" class="form-control form-control-dark" rows="2" placeholder="Например: не звонить в дверь"></textarea>

                                    <button type="submit" class="btn btn-accent w-100 mt-3 py-2 fw-semibold">Оформить и оплатить</button>
                                </form>
                            @else
                                <div class="text-center text-secondary py-4">
                                    <p class="mb-0">Корзина пуста</p>
                                    <a href="/" class="text-accent text-decoration-none">Перейти в меню</a>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ($activeOrder)
                        <div class="card card-custom mb-4">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3">Активный заказ #{{ $activeOrder->order_id }}</h6>

                                <div class="order-progress">
                                    @php
                                        $statusToStep = ['new' => 1, 'cooking' => 2, 'delivering' => 3, 'delivered' => 4];
                                        $currentStep = $statusToStep[$activeOrder->status->code ?? 'new'] ?? 1;
                                    @endphp
                                    <div class="d-flex gap-2">
                                        @foreach (['new' => 'Новый', 'cooking' => 'Готовится', 'delivering' => 'В пути', 'delivered' => 'Доставлен'] as $code => $label)
                                            @php
                                                $stageStep = $statusToStep[$code] ?? 1;
                                                $isActive = $currentStep === $stageStep;
                                                $isDone = $stageStep < $currentStep;
                                            @endphp
                                            <div class="flex-1 text-center">
                                                <div style="height:4px;border-radius:2px;background:{{ $isActive || $isDone ? '#22C55E' : '#2C2C30' }};"></div>
                                                <div class="small mt-2 {{ $isActive || $isDone ? 'text-success fw-semibold' : 'text-secondary' }}">{{ $label }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <p class="small text-secondary mt-3 mb-0">{{ $activeOrder->status->name ?? 'Статус заказа' }}.</p>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="card card-custom text-center py-4">
                        <p class="text-secondary mb-3">Войдите, чтобы добавлять блюда в корзину</p>
                        <a href="{{ route('login') }}" class="btn btn-accent w-100 mb-2">Войти</a>
                        <a href="{{ route('register.form') }}" class="btn btn-dark-outline w-100">Регистрация</a>
                    </div>
                @endif
            @endauth
        </div>

    </div>
</div>
@endsection