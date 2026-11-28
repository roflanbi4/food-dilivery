@extends('layouts.app')

@section('title', 'Управление — БыстроЕм')

@section('content')
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <div class="container-fluid px-0">
            <div class="card-custom p-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
<div class="container-fluid px-0">
    <div class="row g-4">

        <!-- KPI-блок: 4 карточки в ряд -->
        <div class="col-12">
            <h2 class="mb-4 fw-bold text-white">KPI заказов</h2>
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-3">
                    <div class="card-custom p-3 h-100 text-center">
                        <h5 class="text-secondary mb-1">Выручка</h5>
                        <p style="color:#FFFFFF; font-size:24px; font-weight:700; margin:0;">₽ {{ $totalRevenue }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="card-custom p-3 h-100 text-center">
                        <h5 class="text-secondary mb-1">Доставлено</h5>
                        <p style="color:#FFFFFF; font-size:24px; font-weight:700; margin:0;">{{ $deliveredCount }} заказов</p>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="card-custom p-3 h-100 text-center">
                        <h5 class="text-secondary mb-1">Средний чек</h5>
                        <p style="color:#FFFFFF; font-size:24px; font-weight:700; margin:0;">₽ {{ $avgCheck }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="card-custom p-3 h-100 text-center">
                        <h5 class="text-secondary mb-1">Активные</h5>
                        <p style="color:#FFFFFF; font-size:24px; font-weight:700; margin:0;">{{ $activeOrdersCount }} заказов</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- УПРАВЛЕНИЕ ЗАКАЗАМИ -->
        <div class="col-12 mb-4">
            <h2 class="mb-4 fw-bold text-white">Управление заказами</h2>

            <div class="mb-3">
                <button class="btn btn-dark-outline mx-1 {{ request()->query('status_id') == null ? 'active' : '' }}"><a href="{{ url()->current() }}" style="color:inherit;">Все</a></button>
                @foreach ($statuses as $status)
                    <button class="btn btn-dark-outline mx-1 {{ request()->query('status_id') == $status->status_id ? 'active' : '' }}"><a href="{{ url()->current() . '?status_id=' . $status->status_id }}" style="color:inherit;">{{ $status->name }}</a></button>
                @endforeach
            </div>

            <div class="card-custom p-3 table-responsive">
                <table class="table table-dark align-middle mb-0" style="--bs-table-bg: #1C1C1F; --bs-table-border-color: #2C2C30;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Клиент</th>
                        <th>Адрес доставки</th>
                        <th>Блюдо</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Курьер</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>#{{ $order->order_id }}</td>
                            <td>{{ $order->user->full_name }}, {{ $order->user->phone }}</td>
                            <td>{{ $order->address->city }}, ул. {{ $order->address->street }}, {{ $order->address->house }}{{ $order->address->flat ? ', кв. ' . $order->address->flat : '' }}</td>
                            <td>{{ $order->items->first()?->dish->name ?? 'Блюдо' }}</td>
                            <td>{{ number_format($order->items->sum(function ($i) { return $i->price_at_order * $i->quantity; }) + ($order->delivery_price ?? 0), 0, ',', ' ') }} ₽</td>
                            <td><span class="badge {{ $order->status->code == 'delivered' ? 'bg-success' : 'bg-secondary' }}">{{ $order->status->name ?? 'Статус' }}</span></td>
                            <td>{{ $order->courier ? $order->courier->full_name ?? '—' : '—' }}</td>
                            <td>
                                <form action="{{ route('manager.orders.update', $order->order_id) }}" method="POST" class="d-flex flex-column gap-2 w-100">
                                    @csrf
                                    <select name="status_id" class="form-select form-select-sm form-control-dark">
                                        @foreach ($statuses as $s)
                                            <option value="{{ $s->status_id }}" {{ $order->status_id == $s->status_id ? 'selected' : '' }}>{{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                    <select name="courier_id" class="form-select form-select-sm form-control-dark">
                                        <option value="">— Курьер не назначен —</option>
                                        @foreach ($couriers as $c)
                                            <option value="{{ $c->user_id }}" {{ $order->courier_id == $c->user_id ? 'selected' : '' }}>{{ $c->full_name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="cancel_reason" class="form-control form-control-dark form-sm" placeholder="Причина отмены" value="{{ old('cancel_reason') }}">
                                    <button type="submit" class="btn btn-accent btn-sm mt-1">Обновить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- УПРАВЛЕНИЕ МЕНЮ (СТОП-ЛИСТ) -->
        <div class="col-12 mb-4">
            <h2 class="mb-4 fw-bold text-white">Управление меню (Стоп-лист)</h2>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                @foreach ($dishes as $dish)
                    <div class="col">
                        <div class="card-custom p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-{{ $dish->category->color ?? 'secondary' }}">{{ $dish->category->name ?? 'Без категории' }}</span>
                            <span class="text-white small">{{ $dish->name }}</span>
                        </div>
                        <div>
                            <form action="{{ route('manager.dishes.toggle', $dish->dish_id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $dish->is_available ? 'btn-danger' : 'btn-success' }} btn-block">
                                    {{ $dish->is_available ? 'Стоп-лист' : 'В наличии' }}
                                </button>
                            </form>
                        </div>
                    </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection