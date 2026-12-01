@extends('layouts.app')

@section('title', 'Панель менеджера — БыстроЕм')

@section('content')
<div class="container-fluid px-0">

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <strong>Ошибка:</strong>
            <ul class="mb-0 mt-2 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        <!-- ЛЕВЫЙ САЙДБАР: навигация -->
        <div class="col-lg-3">
            <div class="card-custom p-3 d-flex flex-column justify-content-between h-100">

                <!-- Верхний блок: заголовок + вкладки -->
                <div>
                    <h6 class="fw-semibold text-uppercase mb-4 fs-11 text-secondary ls-05">УПРАВЛЕНИЕ РЕСТОРАНОМ</h6>

                    <nav class="nav-pills flex-column gap-2">
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start nav-pill active-tab" onclick="return switchManagerTab('orders', this)">
                            <span class="text-white">Активные заказы</span>
                        </a>
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start nav-pill text-secondary" onclick="return switchManagerTab('menu', this)">
                            <span class="text-secondary">Меню и категории</span>
                        </a>
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start nav-pill text-secondary" onclick="return switchManagerTab('stoplist', this)">
                            <span class="text-secondary">Стоп-лист</span>
                        </a>
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start nav-pill text-secondary" onclick="return switchManagerTab('reports', this)">
                            <span class="text-secondary">Отчёты по продажам</span>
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

            <!-- Вкладка 1: Активные заказы -->
            <div id="manager-tab-orders" class="manager-tab-content">
                <!-- Шапка контента -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="fw-bold text-white mb-1 fs-24">Управление заказами</h2>
                            <p class="mb-0 text-secondary fs-14">Отслеживайте статусы и назначайте курьеров в реальном времени.</p>
                        </div>
                        <span class="badge badge-soft-success">● Обновлено только что</span>
                    </div>
                </div>

                <!-- 4 KPI-карточки в ряд -->
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-3">
                        <div class="card-custom p-3 h-100">
                            <p class="kpi-label mb-1">Выручка за сегодня</p>
                            <p class="kpi-value">₽ {{ number_format($totalRevenue, 0, ',', ' ') }}</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card-custom p-3 h-100">
                            <p class="kpi-label mb-1">Активные заказы</p>
                            <p class="kpi-value">{{ $activeOrdersCount }}</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card-custom p-3 h-100">
                            <p class="kpi-label mb-1">Время доставки</p>
                            <p class="kpi-value">28 мин</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card-custom p-3 h-100">
                            <p class="kpi-label mb-1">Топ-блюдо</p>
                            <p class="kpi-value-sm">Двойной чизбургер</p>
                        </div>
                    </div>
                </div>

                <table class="table table-dark align-middle mb-0 table-dashboard">
                <thead>
                    <tr>
                        <th class="text-start">№ заказа</th>
                        <th class="text-start">Клиент и адрес</th>
                        <th class="text-start">Состав</th>
                        <th class="text-end">Сумма</th>
                        <th class="text-start">Оплата</th>
                        <th class="text-start">Курьер</th>
                        <th class="text-start">Статус заказа</th>
                        <th class="text-end">Действие</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($orders->isEmpty())
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">Заказов пока нет.</td>
                        </tr>
                    @else
                        @foreach ($orders as $order)
                            <tr>
                                <td class="text-start fw-semibold text-white fs-14">#{{ $order->order_id }}</td>
                                <td class="text-start">
                                    <div class="fw-semibold text-white fs-14">{{ $order->user->full_name }}</div>
                                    <div class="text-secondary fs-13">{{ $order->address->city }}, ул. {{ $order->address->street }}, {{ $order->address->house }}{{ $order->address->flat ? ', кв. ' . $order->address->flat : '' }}</div>
                                </td>
                                <td class="text-start text-white fs-13">
                                    {{ $order->items->map(function ($i) { return $i->dish->name ?? 'Блюдо'; })->implode(', ') }}
                                </td>
                                <td class="text-end fw-semibold text-white text-nowrap fs-14">
                                    {{ number_format($order->items->sum(function ($i) { return $i->price_at_order * $i->quantity; }) + ($order->delivery_price ?? 0), 0, ',', ' ') }} ₽
                                </td>
                                <td class="text-start">
                                    <span class="badge badge-soft-success-sm">
                                        {{ ($order->payment->method ?? '') === 'card_online' ? 'Картой онлайн' : 'При получении' }}
                                    </span>
                                </td>
                                <td class="text-start">
                                    <select name="courier_id" form="order-form-{{ $order->order_id }}" class="form-select form-select-sm form-control-dark w-100 form-select-xs">
                                        <option value="">— Курьер не назначен —</option>
                                        @foreach ($couriers as $courier)
                                            <option value="{{ $courier->user_id }}" {{ $order->courier_id == $courier->user_id ? 'selected' : '' }}>{{ $courier->full_name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="text-start">
                                    <select name="status_id" form="order-form-{{ $order->order_id }}" class="form-select form-select-sm form-control-dark w-100 form-select-xs">
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status->status_id }}" {{ $order->status_id == $status->status_id ? 'selected' : '' }}>{{ $status->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="text-end">
                                    <form id="order-form-{{ $order->order_id }}" action="{{ route('manager.orders.update', $order->order_id) }}" method="POST" class="d-inline w-100">
                                        @csrf
                                        <button type="submit" class="btn btn-accent w-100 btn-pill-sm">Сохранить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            </div>
            <!-- Вкладка 2: Меню и категории -->
            <div id="manager-tab-menu" class="manager-tab-content d-none">
                <div class="mb-4">
                    <h2 class="fw-bold text-white mb-1 fs-24">Меню и категории</h2>
                    <p class="mb-0 text-secondary fs-14">Управление блюдами и их доступностью.</p>
                </div>

                <div class="card-custom p-4">
                    <table class="table table-dark align-middle mb-0 table-dashboard">
                        <thead>
                            <tr>
                                <th class="text-start">Блюдо</th>
                                <th class="text-start">Категория</th>
                                <th class="text-start">Вес</th>
                                <th class="text-end">Цена</th>
                                <th class="text-center">Наличие</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dishes as $dish)
                                <tr>
                                    <td class="text-start">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ asset('images/dishes/' . basename($dish->image_url ?? 'dishes/cheeseburger.jpg')) }}" alt="{{ $dish->name }}" class="img-thumb-44">
                                            <div>
                                                <div class="fw-semibold text-white fs-14">{{ $dish->name }}</div>
                                                <div class="text-secondary fs-13">{{ $dish->description ?? 'Описание отсутствует' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-start text-white fs-13">{{ $dish->category->name ?? 'Без категории' }}</td>
                                    <td class="text-start text-secondary fs-13">{{ $dish->weight_g ? $dish->weight_g . ' г' : '—' }}</td>
                                    <td class="text-end fw-semibold text-white fs-14">{{ number_format($dish->price, 0, ',', ' ') }} ₽</td>
                                    <td class="text-center">
                                        <form action="{{ route('manager.dishes.toggle', $dish->dish_id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn {{ $dish->is_available ? 'btn-danger' : 'btn-success' }} btn-pill-xs">
                                                {{ $dish->is_available ? 'Стоп-лист' : 'В наличии' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Вкладка 3: Стоп-лист -->
            <div id="manager-tab-stoplist" class="manager-tab-content d-none">
                <div class="mb-4">
                    <h2 class="fw-bold text-white mb-1 fs-24">Стоп-лист</h2>
                    <p class="mb-0 text-secondary fs-14">Управление доступностью блюд.</p>
                </div>

                <div class="row g-3">
                    @foreach ($dishes as $dish)
                        <div class="col-md-6 col-lg-4">
                            <div class="card-custom p-3 h-100">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="fw-bold text-white fs-16">{{ $dish->name }}</span>
                                    <span class="badge badge-soft-success-sm">{{ $dish->is_available ? 'В наличии' : 'Стоп-лист' }}</span>
                                </div>
                                <div class="text-secondary mb-2 fs-13">{{ $dish->category->name ?? 'Без категории' }}</div>
                                <form action="{{ route('manager.dishes.toggle', $dish->dish_id) }}" method="POST" class="d-inline w-100">
                                    @csrf
                                    <button type="submit" class="btn btn-accent w-100 btn-pill-sm">
                                        {{ $dish->is_available ? 'Добавить в стоп-лист' : 'Вернуть в наличии' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($dishes->isEmpty())
                    <div class="text-center text-secondary py-4 fs-13">Блюд пока нет.</div>
                @endif
            </div>

            <!-- Вкладка 4: Отчёты по продажам -->
            <div id="manager-tab-reports" class="manager-tab-content d-none">
                <div class="mb-4">
                    <h2 class="fw-bold text-white mb-1 fs-24">Отчёты по продажам</h2>
                    <p class="mb-0 text-secondary fs-14">Аналитика выручки и популярности блюд.</p>
                </div>

                <!-- 3 KPI-карточки -->
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-4">
                        <div class="card-custom p-3 h-100">
                            <p class="kpi-label mb-1">Общая выручка</p>
                            <p class="kpi-value">₽ {{ number_format($totalRevenue, 0, ',', ' ') }}</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card-custom p-3 h-100">
                            <p class="kpi-label mb-1">Выполнено заказов</p>
                            <p class="kpi-value">{{ $deliveredCount }}</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card-custom p-3 h-100">
                            <p class="kpi-label mb-1">Средний чек</p>
                            <p class="kpi-value">₽ {{ number_format($avgCheck, 0, ',', ' ') }}</p>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <!-- График выручки -->
                    <div class="col-lg-8">
                        <div class="card-custom p-4 h-100 d-flex flex-column">
                            <h6 class="fw-bold text-white mb-3">Динамика выручки за неделю</h6>
                            <div class="chart-container flex-grow-1">
                                <svg width="100%" height="200" viewBox="0 0 600 200" preserveAspectRatio="none">
                                    <defs>
                                        <linearGradient id="revenueGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                                            <stop offset="0%" stop-color="#FF3126" stop-opacity="0.3" />
                                            <stop offset="100%" stop-color="#FF3126" stop-opacity="0" />
                                        </linearGradient>
                                    </defs>
                                    <path d="M 60 80 L 150 60 L 240 70 L 330 40 L 420 50 L 510 30 L 600 40 L 600 80 L 60 80 Z" fill="url(#revenueGradient)" stroke="#FF3126" stroke-width="4" fill-opacity="0.2" />
                                    <circle cx="60" cy="80" r="4" fill="#FF3126" />
                                    <circle cx="150" cy="60" r="4" fill="#FF3126" />
                                    <circle cx="240" cy="70" r="4" fill="#FF3126" />
                                    <circle cx="330" cy="40" r="4" fill="#FF3126" />
                                    <circle cx="420" cy="50" r="4" fill="#FF3126" />
                                    <circle cx="510" cy="30" r="4" fill="#FF3126" />
                                    <circle cx="600" cy="40" r="4" fill="#FF3126" />
                                </svg>
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <span class="text-secondary fs-12">Пн</span>
                                <span class="text-secondary fs-12">Вт</span>
                                <span class="text-secondary fs-12">Ср</span>
                                <span class="text-secondary fs-12">Чт</span>
                                <span class="text-secondary fs-12">Пт</span>
                                <span class="text-secondary fs-12">Сб</span>
                                <span class="text-secondary fs-12">Вс</span>
                            </div>
                        </div>
                    </div>

                    <!-- Популярные блюда -->
                    <div class="col-lg-4">
                        <div class="card-custom p-3 h-100">
                            <h6 class="fw-bold text-white mb-3 fs-18">Популярные блюда</h6>
                            <table class="table table-dark align-middle mb-0 table-dashboard">
                                <tbody>
                                    @foreach ($dishes->take(5) as $index => $dish)
                                        <tr>
                                            <td class="text-start">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="badge text-white rank-badge">{{ $index + 1 }}</span>
                                                    <img src="{{ asset('images/dishes/' . basename($dish->image_url ?? 'dishes/cheeseburger.jpg')) }}" alt="{{ $dish->name }}" class="img-thumb-28">
                                                    <span class="fw-semibold text-white fs-13">{{ $dish->name }}</span>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <div class="fw-semibold text-white fs-13">{{ number_format($dish->price, 0, ',', ' ') }} ₽</div>
                                                <div class="text-secondary fs-11">{{ $dish->category->name ?? 'Без категории' }}</div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@push('scripts')
    <script src="{{ asset('js/manager.js') }}"></script>
@endpush
@endsection