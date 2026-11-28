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
                    <h6 class="fw-semibold text-uppercase mb-4" style="color: #9CA3AF !important; font-size: 11px; letter-spacing: 0.5px;">УПРАВЛЕНИЕ РЕСТОРАНОМ</h6>

                    <nav class="nav-pills flex-column gap-2">
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start bg-accent text-white active-tab" style="font-weight: 600; font-size: 14px; border: none;" onclick="return switchManagerTab('orders', this)">
                            <span style="color: #FFFFFF;">Активные заказы</span>
                        </a>
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start text-secondary" style="font-weight: 600; font-size: 14px; border: none;" onclick="return switchManagerTab('menu', this)">
                            <span style="color: #9CA3AF;">Меню и категории</span>
                        </a>
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start text-secondary" style="font-weight: 600; font-size: 14px; border: none;" onclick="return switchManagerTab('stoplist', this)">
                            <span style="color: #9CA3AF;">Стоп-лист</span>
                        </a>
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start text-secondary" style="font-weight: 600; font-size: 14px; border: none;" onclick="return switchManagerTab('reports', this)">
                            <span style="color: #9CA3AF;">Отчёты по продажам</span>
                        </a>
                    </nav>
                </div>

                <!-- Нижний блок: состояние ресторана -->
                <div class="mt-5 pt-4 border-top" style="border-color: #2C2C30 !important;">
                    <div class="card-custom p-3" style="background-color: #121214; border-radius: 12px;">
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge" style="background-color: rgba(34, 197, 94, 0.15) !important; color: #22C55E !important; font-size: 11px; font-weight: 500; padding: 6px 12px; border-radius: 7px;">● Ресторан открыт</span>
                        </div>
                        <p class="text-secondary mb-1" style="color: #9CA3AF !important; font-size: 13px; margin: 0;">Ежедневно 10:00–23:00</p>
                        <p class="text-secondary mb-0" style="color: #9CA3AF !important; font-size: 13px; margin: 0;">Тюмень, ул. Республики, 12</p>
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
                            <h2 class="fw-bold text-white mb-1" style="font-size: 24px;">Управление заказами</h2>
                            <p class="mb-0" style="color: #9CA3AF !important; font-size: 14px;">Отслеживайте статусы и назначайте курьеров в реальном времени.</p>
                        </div>
                        <span class="badge" style="background-color: rgba(34, 197, 94, 0.15) !important; color: #22C55E !important; font-size: 11px; font-weight: 500; padding: 6px 12px; border-radius: 7px;">● Обновлено только что</span>
                    </div>
                </div>

                <!-- 4 KPI-карточки в ряд -->
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-3">
                        <div class="card-custom p-3 h-100">
                            <p class="mb-1" style="color: #9CA3AF !important; font-size: 12px; margin: 0;">Выручка за сегодня</p>
                            <p class="mb-0" style="color: #FFFFFF !important; font-size: 28px; font-weight: 700; margin: 0;">₽ {{ number_format($totalRevenue, 0, ',', ' ') }}</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card-custom p-3 h-100">
                            <p class="mb-1" style="color: #9CA3AF !important; font-size: 12px; margin: 0;">Активные заказы</p>
                            <p class="mb-0" style="color: #FFFFFF !important; font-size: 28px; font-weight: 700; margin: 0;">{{ $activeOrdersCount }}</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card-custom p-3 h-100">
                            <p class="mb-1" style="color: #9CA3AF !important; font-size: 12px; margin: 0;">Время доставки</p>
                            <p class="mb-0" style="color: #FFFFFF !important; font-size: 28px; font-weight: 700; margin: 0;">28 мин</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="card-custom p-3 h-100">
                            <p class="mb-1" style="color: #9CA3AF !important; font-size: 12px; margin: 0;">Топ-блюдо</p>
                            <p class="mb-0" style="color: #FFFFFF !important; font-size: 19px; font-weight: 700; margin: 0;">Двойной чизбургер</p>
                        </div>
                    </div>
                </div>

                <table class="table table-dark align-middle mb-0" style="--bs-table-bg: #1C1C1F; --bs-table-border-color: #2C2C30; width: 100%; border-collapse: separate; border-spacing: 0;">
                <thead>
                    <tr>
                        <th class="text-start" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">№ заказа</th>
                        <th class="text-start" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Клиент и адрес</th>
                        <th class="text-start" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Состав</th>
                        <th class="text-end" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Сумма</th>
                        <th class="text-start" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Оплата</th>
                        <th class="text-start" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Курьер</th>
                        <th class="text-start" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Статус заказа</th>
                        <th class="text-end" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Действие</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($orders->isEmpty())
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4" style="color: #9CA3AF !important;">Заказов пока нет.</td>
                        </tr>
                    @else
                        @foreach ($orders as $order)
                            <tr style="border-bottom: 1px solid #2C2C30;">
                                <td class="text-start fw-semibold text-white" style="font-size: 14px; padding: 16px 8px;">#{{ $order->order_id }}</td>
                                <td class="text-start" style="padding: 16px 8px;">
                                    <div class="fw-semibold text-white" style="font-size: 14px;">{{ $order->user->full_name }}</div>
                                    <div class="text-secondary" style="color: #9CA3AF !important; font-size: 13px;">{{ $order->address->city }}, ул. {{ $order->address->street }}, {{ $order->address->house }}{{ $order->address->flat ? ', кв. ' . $order->address->flat : '' }}</div>
                                </td>
                                <td class="text-start text-white" style="font-size: 13px; padding: 16px 8px;">
                                    {{ $order->items->map(function ($i) { return $i->dish->name ?? 'Блюдо'; })->implode(', ') }}
                                </td>
                                <td class="text-end fw-semibold text-white text-nowrap" style="font-size: 14px; padding: 16px 8px;">
                                    {{ number_format($order->items->sum(function ($i) { return $i->price_at_order * $i->quantity; }) + ($order->delivery_price ?? 0), 0, ',', ' ') }} ₽
                                </td>
                                <td class="text-start" style="padding: 16px 8px;">
                                    <span class="badge" style="background-color: rgba(34, 197, 94, 0.15) !important; color: #22C55E !important; font-size: 10px; font-weight: 500; padding: 4px 8px; border-radius: 7px;">
                                        {{ $order->payment->method === 'card_online' ? 'Картой онлайн' : 'При получении' }}
                                    </span>
                                </td>
                                <td class="text-start" style="padding: 16px 8px;">
                                    <select class="form-select form-select-sm form-control-dark w-100" style="font-size: 12px; border-radius: 8px;">
                                        <option value="">— Курьер не назначен —</option>
                                        @foreach ($couriers as $courier)
                                            <option value="{{ $courier->user_id }}" {{ $order->courier_id == $courier->user_id ? 'selected' : '' }}>{{ $courier->full_name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="text-start" style="padding: 16px 8px;">
                                    <select class="form-select form-select-sm form-control-dark w-100" style="font-size: 12px; border-radius: 8px;">
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status->status_id }}" {{ $order->status_id == $status->status_id ? 'selected' : '' }}>{{ $status->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="text-end" style="padding: 16px 8px;">
                                    <form action="{{ route('manager.orders.update', $order->order_id) }}" method="POST" class="d-inline w-100">
                                        @csrf
                                        <button type="submit" class="btn btn-accent w-100" style="font-weight: 600; font-size: 13px; padding: 8px 16px; border-radius: 10px;">Сохранить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
            </div>
        </div>
            <!-- Вкладка 2: Меню и категории -->
            <div id="manager-tab-menu" class="manager-tab-content d-none">
                <div class="mb-4">
                    <h2 class="fw-bold text-white mb-1" style="font-size: 24px;">Меню и категории</h2>
                    <p class="mb-0" style="color: #9CA3AF !important; font-size: 14px;">Управление блюдами и их доступностью.</p>
                </div>

                <div class="card-custom p-4">
                    <table class="table table-dark align-middle mb-0" style="--bs-table-bg: #1C1C1F; --bs-table-border-color: #2C2C30; width: 100%; border-collapse: separate; border-spacing: 0;">
                        <thead>
                            <tr>
                                <th class="text-start" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Блюдо</th>
                                <th class="text-start" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Категория</th>
                                <th class="text-start" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Вес</th>
                                <th class="text-end" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Цена</th>
                                <th class="text-center" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Наличие</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dishes as $dish)
                                <tr style="border-bottom: 1px solid #2C2C30;">
                                    <td class="text-start" style="padding: 16px 8px;">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ asset('images/dishes/' . basename($dish->image_url ?? 'dishes/cheeseburger.jpg')) }}" alt="{{ $dish->name }}" style="width: 44px; height: 44px; border-radius: 12px; object-fit: cover;">
                                            <div>
                                                <div class="fw-semibold text-white" style="font-size: 14px;">{{ $dish->name }}</div>
                                                <div class="text-secondary" style="color: #9CA3AF !important; font-size: 13px;">{{ $dish->description ?? 'Описание отсутствует' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-start text-white" style="font-size: 13px; padding: 16px 8px;">{{ $dish->category->name ?? 'Без категории' }}</td>
                                    <td class="text-start text-secondary" style="color: #9CA3AF !important; font-size: 13px; padding: 16px 8px;">{{ $dish->weight_g ? $dish->weight_g . ' г' : '—' }}</td>
                                    <td class="text-end fw-semibold text-white" style="font-size: 14px; padding: 16px 8px;">{{ number_format($dish->price, 0, ',', ' ') }} ₽</td>
                                    <td class="text-center" style="padding: 16px 8px;">
                                        <form action="{{ route('manager.dishes.toggle', $dish->dish_id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm {{ $dish->is_available ? 'btn-danger' : 'btn-success' }}" style="font-weight: 600; font-size: 13px; padding: 6px 16px; border-radius: 10px;">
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
                    <h2 class="fw-bold text-white mb-1" style="font-size: 24px;">Стоп-лист</h2>
                    <p class="mb-0" style="color: #9CA3AF !important; font-size: 14px;">Управление доступностью блюд.</p>
                </div>

                <div class="row g-3">
                    @foreach ($dishes as $dish)
                        <div class="col-md-6 col-lg-4">
                            <div class="card-custom p-3 h-100">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="fw-bold text-white" style="font-size: 16px;">{{ $dish->name }}</span>
                                    <span class="badge" style="background-color: {{ $dish->is_available ? 'rgba(34, 197, 94, 0.15)' : 'rgba(255, 49, 38, 0.15)' }} !important; color: {{ $dish->is_available ? '#22C55E' : '#FF3126' }} !important; font-size: 11px; font-weight: 500; padding: 6px 12px; border-radius: 7px;">
                                        {{ $dish->is_available ? 'В наличии' : 'Стоп-лист' }}
                                    </span>
                                </div>
                                <div class="text-secondary mb-2" style="color: #9CA3AF !important; font-size: 13px;">{{ $dish->category->name ?? 'Без категории' }}</div>
                                <form action="{{ route('manager.dishes.toggle', $dish->dish_id) }}" method="POST" class="d-inline w-100">
                                    @csrf
                                    <button type="submit" class="btn btn-accent w-100" style="font-weight: 600; font-size: 13px; padding: 8px 16px; border-radius: 10px;">
                                        {{ $dish->is_available ? 'Добавить в стоп-лист' : 'Вернуть в наличии' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($dishes->isEmpty())
                    <div class="text-center text-secondary py-4" style="color: #9CA3AF !important;">Блюд пока нет.</div>
                @endif
            </div>

            <!-- Вкладка 4: Отчёты по продажам -->
            <div id="manager-tab-reports" class="manager-tab-content d-none">
                <div class="mb-4">
                    <h2 class="fw-bold text-white mb-1" style="font-size: 24px;">Отчёты по продажам</h2>
                    <p class="mb-0" style="color: #9CA3AF !important; font-size: 14px;">Аналитика выручки и популярности блюд.</p>
                </div>

                <!-- 3 KPI-карточки -->
                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-4">
                        <div class="card-custom p-3 h-100">
                            <p class="mb-1" style="color: #9CA3AF !important; font-size: 12px; margin: 0;">Общая выручка</p>
                            <p class="mb-0" style="color: #FFFFFF !important; font-size: 28px; font-weight: 700; margin: 0;">₽ {{ number_format($totalRevenue, 0, ',', ' ') }}</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card-custom p-3 h-100">
                            <p class="mb-1" style="color: #9CA3AF !important; font-size: 12px; margin: 0;">Выполнено заказов</p>
                            <p class="mb-0" style="color: #FFFFFF !important; font-size: 28px; font-weight: 700; margin: 0;">{{ $deliveredCount }}</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card-custom p-3 h-100">
                            <p class="mb-1" style="color: #9CA3AF !important; font-size: 12px; margin: 0;">Средний чек</p>
                            <p class="mb-0" style="color: #FFFFFF !important; font-size: 28px; font-weight: 700; margin: 0;">₽ {{ number_format($avgCheck, 0, ',', ' ') }}</p>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <!-- График выручки -->
                    <div class="col-lg-8">
                        <div class="card-custom p-4 h-100">
                            <h6 class="fw-bold text-white mb-3" style="font-size: 18px;">Динамика выручки за неделю</h6>
                            <div style="height: 200px; position: relative;">
                                <svg width="100%" height="100%" viewBox="0 0 100 60" preserveAspectRatio="none">
                                    <defs>
                                        <linearGradient id="revenueGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                                            <stop offset="0%" style="stop-color:#FF3126;stop-opacity:0.3" />
                                            <stop offset="100%" style="stop-color:#FF3126;stop-opacity:0" />
                                        </linearGradient>
                                    </defs>
                                    <path d="M 10 40 L 25 30 L 40 35 L 55 20 L 70 25 L 85 15 L 100 20 L 100 40 L 10 40 Z" fill="url(#revenueGradient)" stroke="#FF3126" stroke-width="2" fill-opacity="0.2" />
                                    <circle cx="10" cy="40" r="2" fill="#FF3126" />
                                    <circle cx="25" cy="30" r="2" fill="#FF3126" />
                                    <circle cx="40" cy="35" r="2" fill="#FF3126" />
                                    <circle cx="55" cy="20" r="2" fill="#FF3126" />
                                    <circle cx="70" cy="25" r="2" fill="#FF3126" />
                                    <circle cx="85" cy="15" r="2" fill="#FF3126" />
                                    <circle cx="100" cy="20" r="2" fill="#FF3126" />
                                </svg>
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <span class="text-secondary" style="color: #9CA3AF !important; font-size: 12px;">Пн</span>
                                <span class="text-secondary" style="color: #9CA3AF !important; font-size: 12px;">Вт</span>
                                <span class="text-secondary" style="color: #9CA3AF !important; font-size: 12px;">Ср</span>
                                <span class="text-secondary" style="color: #9CA3AF !important; font-size: 12px;">Чт</span>
                                <span class="text-secondary" style="color: #9CA3AF !important; font-size: 12px;">Пт</span>
                                <span class="text-secondary" style="color: #9CA3AF !important; font-size: 12px;">Сб</span>
                                <span class="text-secondary" style="color: #9CA3AF !important; font-size: 12px;">Вс</span>
                            </div>
                        </div>
                    </div>

                    <!-- Популярные блюда -->
                    <div class="col-lg-4">
                        <div class="card-custom p-3 h-100">
                            <h6 class="fw-bold text-white mb-3" style="font-size: 18px;">Популярные блюда</h6>
                            <table class="table table-dark align-middle mb-0" style="--bs-table-bg: #1C1C1F; --bs-table-border-color: #2C2C30; width: 100%; border-collapse: separate; border-spacing: 0;">
                                <tbody>
                                    @foreach ($dishes->take(5) as $index => $dish)
                                        <tr style="border-bottom: 1px solid #2C2C30;">
                                            <td class="text-start" style="padding: 8px 0;">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="badge text-white" style="background-color: #121214; font-size: 11px; font-weight: 700; width: 20px; text-align: center;">{{ $index + 1 }}</span>
                                                    <img src="{{ asset('images/dishes/' . basename($dish->image_url ?? 'dishes/cheeseburger.jpg')) }}" alt="{{ $dish->name }}" style="width: 28px; height: 28px; border-radius: 8px; object-fit: cover;">
                                                    <span class="fw-semibold text-white" style="font-size: 13px;">{{ $dish->name }}</span>
                                                </div>
                                            </td>
                                            <td class="text-end" style="padding: 8px 0;">
                                                <div class="fw-semibold text-white" style="font-size: 13px;">{{ number_format($dish->price, 0, ',', ' ') }} ₽</div>
                                                <div class="text-secondary" style="color: #9CA3AF !important; font-size: 11px;">{{ $dish->category->name ?? 'Без категории' }}</div>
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

<script>
    function switchManagerTab(tabName, element) {
        document.querySelectorAll('[id^="manager-tab-"]').forEach(function(el) {
            el.classList.add('d-none');
        });
        document.querySelectorAll('.nav-pills .nav-link').forEach(function(link) {
            link.style.setProperty('background', 'transparent', 'important');
            link.style.setProperty('color', '#9CA3AF', 'important');
            link.querySelector('span').style.color = '#9CA3AF';
        });

        document.getElementById('manager-tab-' + tabName).classList.remove('d-none');

        element.style.setProperty('background-color', '#FF3126', 'important');
        element.style.setProperty('color', '#FFFFFF', 'important');
        element.querySelector('span').style.color = '#FFFFFF';
        return false;
    }
</script>
@endsection