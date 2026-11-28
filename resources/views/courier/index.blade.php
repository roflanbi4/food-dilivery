@extends('layouts.app')

@section('title', 'Кабинет курьера — БыстроЕм')

@section('content')
<div class="container-fluid px-0">
    <div class="row g-4">

        <!-- Активные доставки -->
        <div class="col-12 mb-4">
            <h2 class="mb-4 fw-bold text-white">Активные доставки</h2>

            @if (count($activeOrders) === 0)
                <p class="text-secondary">Нет активных заказов</p>
            @else
                @foreach ($activeOrders as $order)
                    <div class="card-custom p-4 mb-3">
                        <h5 class="fw-bold text-white mb-3">Заказ #{{ $order->order_id }}</h5>

                        <div class="mb-3">
                            <span class="text-secondary">Клиент:</span>
                            <span class="text-white fw-medium">{{ $order->user->full_name }}, {{ $order->user->phone }}</span>
                        </div>

                        <div class="mb-3">
                            <span class="text-secondary">Адрес:</span>
                            <span class="text-white">{{ $order->address->city }}, ул. {{ $order->address->street }}, {{ $order->address->house }}{{ $order->address->flat ? ', кв. ' . $order->address->flat : '' }}</span>
                        </div>

                        <div class="mb-3">
                            <span class="text-secondary">Блюда:</span>
                            <div class="text-white small mt-1">
                                @foreach ($order->items as $item)
                                    {{ $item->dish->name }} × {{ $item->quantity }}<br>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <span class="text-secondary">Сумма:</span>
                            <span class="text-white fw-bold">{{ number_format($order->items->sum(fn($i) => $i->price_at_order * $i->quantity) + ($order->delivery_price ?? 0), 0, ',', ' ') }} ₽</span>
                        </div>

                        <div class="mb-3">
                            <span class="text-secondary">Способ оплаты:</span>
                            <span class="text-white">{{ ($order->payment->method ?? '') === 'card_online' ? 'Картой онлайн' : (($order->payment->method ?? '') === 'cash' ? 'При получении' : '—') }}</span>
                        </div>

                        <form action="{{ route('courier.orders.complete', $order->order_id) }}" method="POST" class="d-flex mt-3">
                            @csrf
                            <button type="submit" class="btn btn-accent">Подтвердить доставку</button>
                        </form>
                    </div>
                @endforeach
            @endif
        </div>

        <!-- Выполненные доставки -->
        <div class="col-12 mt-4">
            <h2 class="mb-4 fw-bold text-white">Выполненные доставки</h2>

            @if (count($deliveredOrders) === 0)
                <p class="text-secondary">История пуста</p>
            @else
                <div class="card-custom p-3 table-responsive">
                    <table class="table table-dark align-middle mb-0" style="--bs-table-bg: #1C1C1F; --bs-table-border-color: #2C2C30;">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Клиент</th>
                                <th>Адрес</th>
                                <th>Сумма</th>
                                <th>Дата</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($deliveredOrders as $order)
                                <tr>
                                    <td>#{{ $order->order_id }}</td>
                                    <td>{{ $order->user->full_name }}, {{ $order->user->phone }}</td>
                                    <td>{{ $order->address->city }}, ул. {{ $order->address->street }} {{ $order->address->house }}{{ $order->address->flat ? ', кв. ' . $order->address->flat : '' }}</td>
                                    <td>{{ number_format($order->items->sum(fn($i) => $i->price_at_order * $i->quantity) + ($order->delivery_price ?? 0), 0, ',', ' ') }} ₽</td>
                                    <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d.m.Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
