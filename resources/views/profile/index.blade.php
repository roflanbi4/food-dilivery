@extends('layouts.app')

@section('title', 'Личный кабинет — БыстроЕм')

@section('content')
<div class="container">

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4">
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

        <!-- ЛЕВАЯ КОЛОНКА -->
        <div class="col-lg-4">

            <!-- Личные данные -->
            <div class="card card-custom mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Личные данные</h6>

                    <p class="mb-1 small text-secondary">ФИО</p>
                    <p class="mb-3 fw-semibold">{{ $user->full_name }}</p>

                    <p class="mb-1 small text-secondary">Email</p>
                    <p class="mb-3 fw-semibold text-secondary">{{ $user->email }}</p>

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small text-secondary">ФИО</label>
                            <input type="text" name="full_name"
                                   class="form-control form-control-dark"
                                   value="{{ old('full_name', $user->full_name) }}"
                                   maxlength="150" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-secondary">Телефон</label>
                            <input type="text" name="phone"
                                   class="form-control form-control-dark"
                                   value="{{ old('phone', $user->phone) }}"
                                   maxlength="20" required>
                        </div>
                        <button type="submit" class="btn btn-accent w-100">Сохранить</button>
                    </form>
                </div>
            </div>
            <!-- Мои адреса -->
            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Мои адреса</h6>

                    @if ($addresses->isNotEmpty())
                        <div class="mb-3">
                            @foreach ($addresses as $address)
                                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                    <div>
                                        <div class="fw-semibold small">
                                            {{ $address->city }}, ул. {{ $address->street }}, {{ $address->house }}{{ $address->flat ? ', кв. ' . $address->flat : '' }}
                                        </div>
                                        @if ($address->comment)
                                            <div class="text-secondary" style="font-size: 12px;">{{ $address->comment }}</div>
                                        @endif
                                    </div>
                                    <form action="{{ route('profile.addresses.delete', $address->address_id) }}"
                                          method="POST" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-dark-outline">Удалить</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-secondary small mb-3">Адресов пока нет.</p>
                    @endif

                    <form action="{{ route('profile.addresses.store') }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <input type="text" name="city" class="form-control form-control-dark"
                                   placeholder="Город" value="{{ old('city') }}" required>
                        </div>
                        <div class="mb-2">
                            <input type="text" name="street" class="form-control form-control-dark"
                                   placeholder="Улица" value="{{ old('street') }}" required>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <input type="text" name="house" class="form-control form-control-dark"
                                       placeholder="Дом" value="{{ old('house') }}" required>
                            </div>
                            <div class="col-6">
                                <input type="text" name="flat" class="form-control form-control-dark"
                                       placeholder="Квартира" value="{{ old('flat') }}">
                            </div>
                        </div>
                        <div class="mb-2">
                            <textarea name="comment" class="form-control form-control-dark"
                                      placeholder="Комментарий" rows="2">{{ old('comment') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-accent w-100">Добавить адрес</button>
                    </form>
                </div>
            </div>

        </div>
<!-- ПРАВАЯ КОЛОНКА -->
        <div class="col-lg-8">

            <div class="card card-custom">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">История заказов</h6>

                    @if ($orders->isEmpty())
                        <p class="text-secondary">Заказов пока нет.</p>
                    @else
                        @foreach ($orders as $order)
                            <div class="border-bottom pb-3 mb-3">

                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="fw-bold">#{{ $order->order_id }}</div>
                                    <span class="badge {{ $order->status->code === 'delivered' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $order->status->name ?? 'Статус' }}
                                    </span>
                                </div>

                                <div class="text-secondary small mb-1">{{ $order->created_at }}</div>

                                @if ($order->address)
                                    <div class="small mb-1">
                                        📍 {{ $order->address->city }}, ул. {{ $order->address->street }}, {{ $order->address->house }}
                                    </div>
                                @endif

                                <div class="small mb-1">
                                    @foreach ($order->items as $item)
                                        {{ $item->dish->name ?? 'Блюдо' }} × {{ $item->quantity }}<br>
                                    @endforeach
                                </div>

                                <div class="small fw-semibold mb-1">
                                    Итого:
                                    {{ number_format($order->items->sum(function ($i) { return $i->price_at_order * $i->quantity; }) + ($order->delivery_price ?? 0), 0, ',', ' ') }} ₽
                                </div>

                                <div class="text-secondary" style="font-size: 12px;">Оплата: {{ $order->payment_method }}</div>

                                @if ($order->payment)
                                    <div class="small text-secondary">Статус оплаты: {{ $order->payment->status }}</div>
                                @endif

                                {{-- Блок отзыва --}}
                                @if ($order->status->code === 'delivered')
                                    @if (in_array($order->order_id, $reviewedOrderIds))
                                        <span class="badge bg-success mt-2">Отзыв оставлен ✓</span>
                                    @else
                                        <form action="{{ route('profile.orders.review', $order->order_id) }}"
                                              method="POST" class="mt-2">
                                            @csrf
                                            <div class="row g-2 align-items-end">
                                                <div class="col-4">
                                                    <label class="form-label small text-secondary">Оценка</label>
                                                    <select name="rating" class="form-select form-select-dark">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}">{{ $i }} ★</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <div class="col-8">
                                                    <label class="form-label small text-secondary">Комментарий</label>
                                                    <input type="text" name="comment" class="form-control form-control-dark"
                                                           placeholder="Комментарий" value="{{ old('comment') }}">
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-accent btn-sm mt-2">Оставить отзыв</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
