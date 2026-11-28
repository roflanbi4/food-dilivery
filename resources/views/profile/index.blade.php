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
                    <h6 class="fw-semibold text-uppercase mb-4" style="color: #9CA3AF !important; font-size: 11px; letter-spacing: 0.5px;">ЛИЧНЫЙ КАБИНЕТ</h6>

                    <nav class="nav-pills flex-column gap-2">
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start text-secondary" style="font-weight: 600; font-size: 14px; border: none;" onclick="return switchTab('profile', this)">
                            <span style="color: #9CA3AF;">Профиль</span>
                        </a>
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start bg-accent text-white active-tab" style="font-weight: 600; font-size: 14px; border: none;" onclick="return switchTab('orders', this)">
                            <span style="color: #FFFFFF;">История заказов</span>
                        </a>
                        <a href="#" class="nav-link d-flex align-items-center gap-2 py-2 px-3 rounded-10 text-start text-secondary" style="font-weight: 600; font-size: 14px; border: none;" onclick="return switchTab('addresses', this)">
                            <span style="color: #9CA3AF;">Мои адреса</span>
                        </a>
                    </nav>
                </div>

                <!-- Нижний блок: имя, телефон, выход -->
                <div class="mt-5 pt-4 border-top" style="border-color: #2C2C30 !important;">
                    <div class="fw-bold text-white mb-1" style="font-size: 15px;">{{ Auth::user()->full_name }}</div>
                    <div class="text-secondary mb-3" style="color: #9CA3AF !important; font-size: 13px;">{{ Auth::user()->phone }}</div>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                        @csrf
                        <button type="submit" class="btn w-100 text-start" style="background: transparent; border: none; color: #9CA3AF !important; font-size: 13px; font-weight: 500; padding: 0; text-decoration: none;">Выйти из аккаунта</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ПРАВАЯ ОБЛАСТЬ: основной контент -->
        <div class="col-lg-9">

            <!-- Шапка контента -->
            <div class="mb-4">
                <h2 class="fw-bold text-white mb-1" style="font-size: 32px;">Рады видеть вас, {{ Auth::user()->full_name }}</h2>
                <p class="mb-0" style="color: #9CA3AF !important; font-size: 14px;">Все ваши заказы и адреса — в одном месте.</p>
            </div>

            <!-- Блок: Сохранённые адреса -->
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-white mb-0" style="font-size: 20px;">Сохранённые адреса</h6>
                    <button type="button" class="btn" style="background-color: #1C1C1F; border: 1px solid #2C2C30; color: #FFFFFF !important; font-weight: 600; font-size: 13px; padding: 8px 16px; border-radius: 10px;" data-bs-toggle="collapse" data-bs-target="#addAddressForm">
                        + Добавить адрес
                    </button>
                </div>

                <div class="row g-3">
                    @if ($addresses->isNotEmpty())
                        @foreach ($addresses as $index => $address)
                            <div class="col-md-6">
                                <div class="card-custom p-3 h-100">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="fw-bold text-white" style="font-size: 16px;">
                                            {{ $index === 0 ? 'Дом' : ($address->city ?? 'Адрес') }}
                                        </span>
                                        @if ($index === 0)
                                            <span class="badge" style="background-color: rgba(34, 197, 94, 0.15) !important; color: #22C55E !important; font-size: 11px; font-weight: 500; padding: 6px 12px; border-radius: 7px;">Основной</span>
                                        @endif
                                    </div>
                                    <div class="text-white mb-1" style="font-size: 14px; font-weight: 500;">
                                        {{ $address->city }}, ул. {{ $address->street }}, {{ $address->house }}{{ $address->flat ? ', кв. ' . $address->flat : '' }}
                                    </div>
                                    @if ($address->comment)
                                        <div class="text-secondary mb-2" style="color: #9CA3AF !important; font-size: 12px;">{{ $address->comment }}</div>
                                    @endif
                                    <form action="{{ route('profile.addresses.delete', $address->address_id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-decoration-none" style="color: #FF3126 !important; font-size: 12px; font-weight: 500; background: transparent; border: none; padding: 0; cursor: pointer;">Удалить адрес</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            <p class="text-secondary" style="color: #9CA3AF !important;">Адресов пока нет.</p>
                        </div>
                    @endif
                </div>

                <!-- Форма добавления адреса (коллапс) -->
                <div class="collapse mt-3" id="addAddressForm">
                    <div class="card-custom p-4">
                        <form action="{{ route('profile.addresses.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label d-block" style="color: #FFFFFF !important; font-size: 13px; font-weight: 500;">Город</label>
                                <input type="text" name="city" class="form-control form-control-dark" placeholder="Город" value="{{ old('city') }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label d-block" style="color: #FFFFFF !important; font-size: 13px; font-weight: 500;">Улица</label>
                                <input type="text" name="street" class="form-control form-control-dark" placeholder="Улица" value="{{ old('street') }}" required>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label d-block" style="color: #FFFFFF !important; font-size: 13px; font-weight: 500;">Дом</label>
                                    <input type="text" name="house" class="form-control form-control-dark" placeholder="Дом" value="{{ old('house') }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label d-block" style="color: #FFFFFF !important; font-size: 13px; font-weight: 500;">Квартира</label>
                                    <input type="text" name="flat" class="form-control form-control-dark" placeholder="Кв." value="{{ old('flat') }}">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label d-block" style="color: #FFFFFF !important; font-size: 13px; font-weight: 500;">Комментарий</label>
                                <textarea name="comment" class="form-control form-control-dark" placeholder="Комментарий (подъезд, этаж, домофон)" rows="2">{{ old('comment') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-accent w-auto" style="padding: 10px 24px;">Добавить адрес</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Блок: История заказов -->
            <div class="card-custom p-3 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-white mb-0" style="font-size: 24px;">История заказов</h6>
                    <span class="text-secondary" style="color: #9CA3AF !important; font-size: 12px;">За всё время ⌄</span>
                </div>

                <table class="table table-dark align-middle mb-0" style="--bs-table-bg: #1C1C1F; --bs-table-border-color: #2C2C30; width: 100%; border-collapse: separate; border-spacing: 0;">
                    <thead>
                        <tr>
                            <th class="text-start" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">№ заказа</th>
                            <th class="text-start" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Дата</th>
                            <th class="text-start" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Состав</th>
                            <th class="text-end" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Сумма</th>
                            <th class="text-center" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Статус</th>
                            <th class="text-end" style="color: #9CA3AF !important; font-size: 11px; font-weight: 500; padding: 12px 8px; border: none;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                    @if ($orders->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4" style="color: #9CA3AF !important;">Заказов пока нет.</td>
                        </tr>
                    @else
                        @foreach ($orders as $order)
                            <tr style="border-bottom: 1px solid #2C2C30;">
                                <td class="text-start fw-semibold text-white" style="font-size: 14px; padding: 16px 8px;">#{{ $order->order_id }}</td>
                            <td class="text-start text-secondary" style="color: #9CA3AF !important; font-size: 12px; padding: 16px 8px;">
                                {!! \Carbon\Carbon::parse($order->created_at)->locale('ru')->translatedFormat('d.m.Y') !!}
                            </td>
                            <td class="text-start text-white" style="font-size: 12px; padding: 16px 8px; max-width: 200px;">
                                {{ $order->items->map(function ($i) { return $i->dish->name ?? 'Блюдо'; })->implode(', ') }}
                            </td>
                            <td class="text-end fw-semibold text-white" style="font-size: 14px; padding: 16px 8px;">
                                {{ number_format($order->items->sum(function ($i) { return $i->price_at_order * $i->quantity; }) + ($order->delivery_price ?? 0), 0, ',', ' ') }} ₽
                            </td>
                            <td class="text-center" style="padding: 16px 8px;">
                                <span class="badge" style="background-color: rgba(34, 197, 94, 0.15) !important; color: #22C55E !important; font-size: 11px; font-weight: 500; padding: 6px 12px; border-radius: 7px;">Доставлен</span>
                            </td>
                            <td class="text-end" style="padding: 16px 8px;">
                                @if ($order->status->code === 'delivered' && !in_array($order->order_id, $reviewedOrderIds))
                                    <button type="button" class="btn btn-sm" style="background-color: #121214; border: none; color: #FFFFFF !important; font-weight: 600; font-size: 13px; padding: 6px 16px; border-radius: 10px;" data-bs-toggle="collapse" data-bs-target="#reviewForm-{{ $order->order_id }}">
                                        Оставить отзыв
                                    </button>
                                    <div class="collapse mt-2" id="reviewForm-{{ $order->order_id }}">
                                        <form action="{{ route('profile.orders.review', $order->order_id) }}" method="POST" class="p-3 card-custom">
                                            @csrf
                                            <div class="d-flex gap-2 mb-2">
                                                <label class="form-label small mb-0" style="color: #FFFFFF !important; font-size: 12px; font-weight: 500;">Оценка</label>
                                                <select name="rating" class="form-select form-control-dark flex-fill" style="font-size: 12px;">
                                                    @for ($r = 1; $r <= 5; $r++)
                                                        <option value="{{ $r }}">{{ $r }} ★</option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label d-block small mb-1" style="color: #FFFFFF !important; font-size: 12px; font-weight: 500;">Комментарий</label>
                                                <textarea name="comment" class="form-control form-control-dark" rows="2" placeholder="Комментарий"></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-accent btn-sm">Сохранить отзыв</button>
                                        </form>
                                    </div>
                                @elseif (in_array($order->order_id, $reviewedOrderIds))
                                    <span class="badge" style="background-color: rgba(34, 197, 94, 0.15) !important; color: #22C55E !important; font-size: 11px; font-weight: 500; padding: 6px 12px; border-radius: 7px;">Отзыв оставлен ✓</span>
                                @endif
                                <br>
                                <a href="/" class="btn btn-accent btn-sm" style="color: #FFFFFF !important; font-weight: 600; font-size: 13px; padding: 6px 16px; border-radius: 10px; text-decoration: none;">Повторить заказ</a>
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
                        <label class="form-label d-block" style="color: #FFFFFF !important; font-size: 13px; font-weight: 500;">ФИО</label>
                        <input type="text" name="full_name" class="form-control form-control-dark" value="{{ old('full_name', Auth::user()->full_name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block" style="color: #FFFFFF !important; font-size: 13px; font-weight: 500;">Email</label>
                        <input type="email" name="email" class="form-control form-control-dark" value="{{ Auth::user()->email }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block" style="color: #FFFFFF !important; font-size: 13px; font-weight: 500;">Телефон</label>
                        <input type="text" name="phone" class="form-control form-control-dark" value="{{ old('phone', Auth::user()->phone) }}" required>
                    </div>
                    <button type="submit" class="btn btn-accent w-auto" style="padding: 10px 24px;">Сохранить</button>
                </form>
            </div>
        </div>

        <!-- Вкладка: Мои адреса -->
        <div id="tab-addresses-content" class="d-none">
            <div class="card-custom p-4">
                <h6 class="fw-bold text-white mb-3" style="font-size: 20px;">Мои адреса</h6>
                @if ($addresses->isNotEmpty())
                    <div class="row g-3">
                        @foreach ($addresses as $address)
                            <div class="col-md-6">
                                <div class="card-custom p-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="fw-bold text-white" style="font-size: 16px;">{{ $address->city ?? 'Адрес' }}</span>
                                        <form action="{{ route('profile.addresses.delete', $address->address_id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-decoration-none" style="color: #FF3126 !important; font-size: 12px; font-weight: 500; background: transparent; border: none; padding: 0; cursor: pointer;">Удалить</button>
                                        </form>
                                    </div>
                                    <div class="text-white mb-1" style="font-size: 14px; font-weight: 500;">
                                        ул. {{ $address->street }}, {{ $address->house }}{{ $address->flat ? ', кв. ' . $address->flat : '' }}
                                    </div>
                                    @if ($address->comment)
                                        <div class="text-secondary mb-2" style="color: #9CA3AF !important; font-size: 12px;">{{ $address->comment }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-secondary" style="color: #9CA3AF !important;">Адресов пока нет.</p>
                @endif
            </div>
        </div>

        </div>

    </div>
</div>

<script>
    function switchTab(tabName, element) {
        document.querySelectorAll('[id^="tab-"]').forEach(function(el) {
            el.classList.add('d-none');
        });
        document.querySelectorAll('.nav-pills .nav-link').forEach(function(link) {
            link.classList.remove('bg-accent', 'text-white');
            link.classList.add('text-secondary');
            link.querySelector('span').style.color = '#9CA3AF';
        });

        document.getElementById('tab-' + tabName + '-content').classList.remove('d-none');

        element.classList.remove('text-secondary');
        element.classList.add('bg-accent', 'text-white');
        element.querySelector('span').style.color = '#FFFFFF';
        return false;
    }

    window.addEventListener('DOMContentLoaded', function() {
        var ordersTab = document.querySelector('.nav-pills .nav-link:nth-child(2)');
        if (ordersTab) {
            ordersTab.classList.remove('text-secondary');
            ordersTab.classList.add('bg-accent', 'text-white');
            ordersTab.querySelector('span').style.color = '#FFFFFF';
        }
        document.getElementById('tab-orders-content')?.classList.remove('d-none');
    });
</script>
@endsection
