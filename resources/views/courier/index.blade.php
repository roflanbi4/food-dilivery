@extends('layouts.app')

@section('title', 'Кабинет курьера — БыстроЕм')

@section('content')
<div class="container-fluid px-0">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="fw-bold text-white mb-1 fs-32">Мои доставки</h1>
            <p class="mb-0 text-secondary">Удачной смены! Сегодня всё по пути.</p>
        </div>
        <div class="d-flex gap-3">
            <div class="card-custom px-4 py-3">
                <p class="mb-1 text-secondary fs-11">Выполнено за смену</p>
                <p class="mb-0 text-white fw-bold fs-22">{{ count($deliveredOrders) }}</p>
            </div>
            <div class="card-custom px-4 py-3">
                <p class="mb-1 text-secondary fs-11">Среднее время</p>
                <p class="mb-0 text-white fw-bold fs-22">24 мин</p>
            </div>
            <div class="card-custom px-4 py-3">
                <p class="mb-1 text-secondary fs-11">На маршруте</p>
                <p class="mb-0 fw-bold text-accent fs-22">{{ count($activeOrders) }}</p>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <!-- Левая колонка: Назначенные заказы -->
        <div class="col-lg-4">
            <h6 class="fw-bold text-white mb-3 fs-16">Назначенные заказы</h6>

            @if (count($activeOrders) === 0)
                <div class="card-custom p-4 text-center">
                    <p class="text-secondary mb-0 fs-14">Нет активных заказов на маршруте</p>
                </div>
            @else
                @foreach ($activeOrders as $index => $order)
                    <div class="card-custom p-3 mb-3 {{ $index === 0 ? 'card-active-border' : '' }}">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="fw-bold text-white fs-16">#{{ $order->order_id }}</span>
                            <span class="badge badge-soft-success-sm">
                                {{ $order->status->code === 'delivering' ? 'Передан курьеру' : 'Готовится' }}
                            </span>
                        </div>
                        <div class="text-white mb-1 fs-14 fw-medium">{{ $order->user->full_name }}</div>
                        <div class="text-secondary mb-2 fs-13">{{ $order->address->city }}, ул. {{ $order->address->street }}, {{ $order->address->house }}{{ $order->address->flat ? ', кв. ' . $order->address->flat : '' }}</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge badge-soft-success-sm">
                                {{ ($order->payment->method ?? '') === 'card_online' ? 'Картой онлайн' : 'При получении' }}
                            </span>
                            <span class="fw-bold text-white text-nowrap fs-16">{{ number_format($order->items->sum(fn($i) => $i->price_at_order * $i->quantity) + ($order->delivery_price ?? 0), 0, ',', ' ') }} ₽</span>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <!-- Правая колонка: детальная карточка активной доставки -->
        <div class="col-lg-8">
            @php
                $currentOrder = $activeOrders->first() ?? null;
            @endphp

            @if ($currentOrder)
                <div class="card-custom p-4">
                    <!-- Шапка -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="fw-bold text-white mb-0 fs-24">Активная доставка #{{ $currentOrder->order_id }}</h2>
                        <span class="badge badge-soft-success">{{ $currentOrder->status->code === 'delivering' ? 'Передан курьеру' : 'Готовится' }}</span>
                    </div>

                    <!-- Схема маршрута -->
                    <div class="route-map mb-3 position-relative">
                        <svg width="100%" height="100%" viewBox="0 0 800 400" preserveAspectRatio="none">
                            <g id="map-viewport">
                            <path d="M 0 100 Q 200 60 400 120 Q 600 180 800 140" stroke="#3B82F6" stroke-width="14" fill="none" opacity="0.4" />
                            <path d="M 0 100 Q 200 60 400 120 Q 600 180 800 140" stroke="#60A5FA" stroke-width="6" fill="none" opacity="0.5" />
                            <line x1="50" y1="80" x2="750" y2="80" stroke="#2C2C30" stroke-width="2" />
                            <line x1="50" y1="160" x2="750" y2="160" stroke="#2C2C30" stroke-width="2" />
                            <line x1="50" y1="240" x2="750" y2="240" stroke="#2C2C30" stroke-width="2" />
                            <line x1="150" y1="40" x2="150" y2="360" stroke="#2C2C30" stroke-width="2" />
                            <line x1="300" y1="40" x2="300" y2="360" stroke="#2C2C30" stroke-width="2" />
                            <line x1="450" y1="40" x2="450" y2="360" stroke="#2C2C30" stroke-width="2" />
                            <line x1="600" y1="40" x2="600" y2="360" stroke="#2C2C30" stroke-width="2" />
                            <path d="M 120 100 Q 200 80 300 120 Q 450 140 580 160" stroke="#FF3126" stroke-width="3" stroke-dasharray="6,4" fill="none" />
                            <circle cx="120" cy="100" r="7" fill="#FF3126" />
                            <text x="120" y="120" text-anchor="middle" fill="#FF3126" font-size="10" font-weight="600">Ресторан «БыстроЕм»</text>
                            <circle cx="580" cy="160" r="7" fill="#FFFFFF" stroke="#FF3126" stroke-width="2" />
                            <text x="580" y="185" text-anchor="middle" fill="#FFFFFF" font-size="10" font-weight="600">{{ $currentOrder->address->street }}, {{ $currentOrder->address->house }}</text>
                            <text x="60" y="70" fill="#9CA3AF" font-size="9" font-weight="600">ул. Республики</text>
                            <text x="60" y="150" fill="#9CA3AF" font-size="9" font-weight="600">ул. Ленина</text>
                            <text x="60" y="230" fill="#9CA3AF" font-size="9" font-weight="600">Первомайская</text>
                            <text x="610" y="30" fill="#9CA3AF" font-size="9" font-weight="600">Профсоюзная</text>
                            </g>
                        </svg>
                        <div class="route-info-chip">~ 3.4 км • 12 мин</div>
                        <div class="map-zoom-controls position-absolute bottom-0 end-0 m-3 d-flex flex-column gap-1">
                            <button type="button" class="btn btn-sm btn-ghost" id="map-zoom-in" style="width: 32px; height: 32px;">+</button>
                            <button type="button" class="btn btn-sm btn-ghost" id="map-zoom-out" style="width: 32px; height: 32px;">−</button>
                        </div>
                    </div>

                    <!-- Два блока маршрута -->
                    <div class="row g-3 my-3">
                        <div class="col-md-6">
                            <div class="route-block">
                                <p class="route-label">ОТКУДА</p>
                                <p class="route-value">Ресторан «БыстроЕм»</p>
                                <p class="route-sub">Тюмень, ул. Республики, 12</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="route-block">
                                <p class="route-label">КУДА</p>
                                <p class="route-value">{{ $currentOrder->address->city }}, {{ $currentOrder->address->street }}, {{ $currentOrder->address->house }}</p>
                                <p class="route-sub">{{ $currentOrder->user->full_name }} • {{ $currentOrder->user->phone }}</p>
                            </div>
                        </div>
                    </div>

                            <!-- Комментарий клиента и состав заказа -->
                    <div class="card-custom p-3 mb-3">
                        <p class="route-label mb-1">Комментарий клиента</p>
                        <p class="text-white mb-2 fs-14">{{ $currentOrder->comment ?? 'Домофон работает, позвонить за 5 минут' }}</p>
                        <p class="route-label mb-1">Состав заказа</p>
                        <p class="text-white mb-0 fs-13">
                            @foreach ($currentOrder->items as $item)
                                {{ $item->dish->name ?? 'Блюдо' }} × {{ $item->quantity }}@if (!$loop->last), @endif
                            @endforeach
                        </p>
                    </div>

                    <!-- Кнопка завершения доставки -->
                    <form action="{{ route('courier.orders.complete', $currentOrder->order_id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-accent w-100 btn-pill-lg">Отметить «Доставлен»</button>
                    </form>
                </div>
            @else
                <div class="card-custom p-4 text-center">
                    <p class="text-secondary mb-2 fs-16 fw-semibold">Ожидание новых заказов</p>
                    <p class="text-secondary mb-0 fs-14">Новые заказы появятся здесь автоматически</p>
                </div>
            @endif
        </div>

        <!-- Выполненные доставки -->
        <div class="col-12 mt-5">
            <h2 class="fw-bold text-white mb-4 fs-24">Выполненные доставки</h2>

            @if (count($deliveredOrders) === 0)
                <p class="text-secondary">История пуста</p>
            @else
                <div class="card-custom p-3 table-responsive">
                    <table class="table table-dark align-middle mb-0 table-dashboard">
                        <thead>
                            <tr>
                                <th class="text-start text-secondary" style="width: 90px;">№ заказа</th>
                                <th class="text-start text-secondary">Клиент</th>
                                <th class="text-start text-secondary">Адрес</th>
                                <th class="text-end text-secondary text-nowrap">Сумма</th>
                                <th class="text-start text-secondary">Дата</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($deliveredOrders as $order)
                                <tr>
                                    <td class="text-start fw-semibold text-white fs-14 max-w-200">#{{ $order->order_id }}</td>
                                    <td class="text-start">
                                        <div class="fw-semibold text-white fs-14">{{ $order->user->full_name }}</div>
                                        <div class="text-secondary fs-13">{{ $order->user->phone }}</div>
                                    </td>
                                    <td class="text-start text-white fs-13">{{ $order->address->city }}, ул. {{ $order->address->street }}, {{ $order->address->house }}{{ $order->address->flat ? ', кв. ' . $order->address->flat : '' }}</td>
                                    <td class="text-end fw-semibold text-white text-nowrap fs-14">{{ number_format($order->items->sum(fn($i) => $i->price_at_order * $i->quantity) + ($order->delivery_price ?? 0), 0, ',', ' ') }} ₽</td>
                                    <td class="text-start text-secondary fs-13">{{ \Carbon\Carbon::parse($order->created_at)->format('d.m.Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>
</div>

@push('scripts')
    <script src="{{ asset('js/courier.js') }}"></script>
@endpush
@endsection
