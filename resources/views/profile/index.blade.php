@extends('layouts.app')

@section('title', 'Личный кабинет — БыстроЕм')

@section('content')
<div class="container-fluid px-0">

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

        <!-- ЛЕВЫЙ САЙДБАР: навигация -->
        <div class="col-lg-3">
            <div class="card-custom p-3 d-flex flex-column justify-content-between h-100">

                <!-- Верхний блок: заголовок + вкладки -->
                <div>
                    <h6 class="fw-semibold text-uppercase mb-4 fs-11 text-secondary ls-05">ЛИЧНЫЙ КАБИНЕТ</h6>

                    <nav class="nav-pills flex-column gap-2">
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start text-secondary nav-pill" onclick="return switchTab('profile', this)">
                            <span class="text-secondary">Профиль</span>
                        </a>
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start bg-accent text-white active-tab nav-pill" onclick="return switchTab('orders', this)">
                            <span class="text-white">История заказов</span>
                        </a>
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start text-secondary nav-pill" onclick="return switchTab('addresses', this)">
                            <span class="text-secondary">Мои адреса</span>
                        </a>
                    </nav>
                </div>

                <!-- Нижний блок: имя, телефон, выход -->
                <div class="mt-5 pt-4 border-top border-border-color">
                    <div class="fw-bold text-white mb-1 fs-15">{{ Auth::user()->full_name }}</div>
                    <div class="text-secondary mb-3 fs-13 text-secondary">{{ Auth::user()->phone }}</div>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                        @csrf
                        <button type="submit" class="btn w-100 text-start btn-logout">Выйти из аккаунта</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ПРАВАЯ ОБЛАСТЬ: основной контент -->
        <div class="col-lg-9">

            <!-- Шапка контента -->
            <div class="mb-4">
                <h2 class="fw-bold text-white mb-1 fs-32">Рады видеть вас, {{ Auth::user()->full_name }}</h2>
                <p class="mb-0 text-secondary fs-14">Все ваши заказы и адреса — в одном месте.</p>
            </div>

            <!-- Блок: Сохранённые адреса -->
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-white mb-0 fs-20">Сохранённые адреса</h6>
                    <button type="button" class="btn btn-outline-surface" data-bs-toggle="collapse" data-bs-target="#addAddressForm">
                        + Добавить адрес
                    </button>
                </div>

                <div class="row g-3">
                    @if ($addresses->isNotEmpty())
                        @foreach ($addresses as $index => $address)
                            <div class="col-md-6">
                                <div class="card-custom p-3 h-100">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="fw-bold text-white fs-16">
                                            {{ $index === 0 ? 'Дом' : ($address->city ?? 'Адрес') }}
                                        </span>
                                        @if ($index === 0)
                                            <span class="badge badge-soft-success">Основной</span>
                                        @endif
                                    </div>
                                    <div class="text-white mb-1 fs-14 fw-medium">
                                        {{ $address->city }}, {{ Str::startsWith($address->street, 'ул.') ? $address->street : 'ул. ' . $address->street }}, {{ $address->house }}{{ $address->flat ? ', кв. ' . $address->flat : '' }}
                                    </div>
                                    @if ($address->comment)
                                        <div class="text-secondary mb-2 fs-12">{{ $address->comment }}</div>
                                    @endif
                                    <form action="{{ route('profile.addresses.delete', $address->address_id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-link-danger">Удалить адрес</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            <p class="text-secondary">Адресов пока нет.</p>
                        </div>
                    @endif
                </div>

                <!-- Форма добавления адреса (коллапс) -->
                <div class="collapse mt-3" id="addAddressForm">
                    <div class="card-custom p-4">
                        <form action="{{ route('profile.addresses.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label d-block label-form">Город</label>
                                <input type="text" name="city" class="form-control form-control-dark" placeholder="Город" value="{{ old('city') }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label d-block label-form">Улица</label>
                                <input type="text" name="street" class="form-control form-control-dark" placeholder="Улица" value="{{ old('street') }}" required>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label d-block label-form">Дом</label>
                                    <input type="text" name="house" class="form-control form-control-dark" placeholder="Дом" value="{{ old('house') }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label d-block label-form">Квартира</label>
                                    <input type="text" name="flat" class="form-control form-control-dark" placeholder="Кв." value="{{ old('flat') }}">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label d-block label-form">Комментарий</label>
                                <textarea name="comment" class="form-control form-control-dark" placeholder="Комментарий (подъезд, этаж, домофон)" rows="2">{{ old('comment') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-accent w-auto btn-pill-md">Добавить адрес</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Блок: История заказов -->
            <div id="tab-orders-content" class="card-custom p-3 mb-4 d-none">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-white mb-0 fs-24">История заказов</h6>
                    <span class="text-secondary fs-12">За всё время ⌄</span>
                </div>

                <table class="table table-dark align-middle mb-0 table-dashboard">
                    <thead>
                        <tr>
                            <th class="text-start" style="width: 90px;">№ заказа</th>
                            <th class="text-start">Дата</th>
                            <th class="text-start">Состав</th>
                            <th class="text-end text-nowrap">Сумма</th>
                            <th class="text-center">Статус</th>
                            <th class="text-end">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                    @if ($orders->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Заказов пока нет.</td>
                        </tr>
                    @else
                        @foreach ($orders as $order)
                            <tr class="table-dashboard tbody-tr">
                                <td class="text-start fw-semibold text-white fs-14">#{{ $order->order_id }}</td>
                            <td class="text-start text-secondary fs-13">
                                {!! \Carbon\Carbon::parse($order->created_at)->locale('ru')->translatedFormat('d.m.Y') !!}
                            </td>
                            <td class="text-start text-white fs-12 max-w-200">
                                {{ $order->items->map(function ($i) { return $i->dish->name ?? 'Блюдо'; })->implode(', ') }}
                            </td>
                            <td class="text-end fw-semibold text-white fs-14 text-nowrap">
                                {{ number_format($order->items->sum(function ($i) { return $i->price_at_order * $i->quantity; }) + ($order->delivery_price ?? 0), 0, ',', ' ') }} ₽
                            </td>
                            <td class="text-center">
                                <span class="badge badge-soft-success">Доставлен</span>
                            </td>
                            <td class="text-end">
                                @if ($order->status->code === 'delivered' && !in_array($order->order_id, $reviewedOrderIds))
                                    <button type="button" class="btn btn-sm btn-ghost" data-bs-toggle="collapse" data-bs-target="#reviewForm-{{ $order->order_id }}">
                                        Оставить отзыв
                                    </button>
                                    <div class="collapse mt-2" id="reviewForm-{{ $order->order_id }}">
                                        <form action="{{ route('profile.orders.review', $order->order_id) }}" method="POST" class="p-3 card-custom">
                                            @csrf
                                            <div class="d-flex gap-2 mb-2">
                                                <label class="form-label small mb-0 label-form">Оценка</label>
                                                <select name="rating" class="form-select form-control-dark flex-fill form-select-xs">
                                                    @for ($r = 1; $r <= 5; $r++)
                                                        <option value="{{ $r }}">{{ $r }} ★</option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label d-block small mb-1 label-form">Комментарий</label>
                                                <textarea name="comment" class="form-control form-control-dark" rows="2" placeholder="Комментарий"></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-accent btn-sm">Сохранить отзыв</button>
                                        </form>
                                    </div>
                                @elseif (in_array($order->order_id, $reviewedOrderIds))
                                    <span class="badge badge-soft-success">Отзыв оставлен ✓</span>
                                @endif
                                <br>
                                <a href="/" class="btn btn-accent btn-sm btn-link-danger">Повторить заказ</a>
                            </td>
                        </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Вкладка: Профиль (редактирование данных) -->
        <div id="tab-profile-content" class="d-none">
            <div class="card-custom p-4">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label d-block label-form">ФИО</label>
                        <input type="text" name="full_name" class="form-control form-control-dark" value="{{ old('full_name', Auth::user()->full_name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block label-form">Email</label>
                        <input type="email" name="email" class="form-control form-control-dark" value="{{ Auth::user()->email }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block label-form">Телефон</label>
                        <input type="text" name="phone" class="form-control form-control-dark" value="{{ old('phone', Auth::user()->phone) }}" required>
                    </div>
                    <button type="submit" class="btn btn-accent w-auto btn-pill-md">Сохранить</button>
                </form>
            </div>
        </div>

        <!-- Вкладка: Мои адреса -->
        <div id="tab-addresses-content" class="d-none">
            <div class="card-custom p-4">
                <h6 class="fw-bold text-white mb-3 fs-20">Мои адреса</h6>
                @if ($addresses->isNotEmpty())
                    <div class="row g-3">
                        @foreach ($addresses as $address)
                            <div class="col-md-6">
                                <div class="card-custom p-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="fw-bold text-white fs-16">{{ $address->city ?? 'Адрес' }}</span>
                                        <form action="{{ route('profile.addresses.delete', $address->address_id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-link-danger">Удалить</button>
                                        </form>
                                    </div>
                                    <div class="text-white mb-1 fs-14 fw-medium">
                                        {{ Str::startsWith($address->street, 'ул.') ? $address->street : 'ул. ' . $address->street }}, {{ $address->house }}{{ $address->flat ? ', кв. ' . $address->flat : '' }}
                                    </div>
                                    @if ($address->comment)
                                        <div class="text-secondary mb-2 fs-12">{{ $address->comment }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-secondary">Адресов пока нет.</p>
                @endif
            </div>
        </div>

        </div>

    </div>
</div>
@push('scripts')
    <script src="{{ asset('js/profile.js') }}"></script>
@endpush
@endsection
