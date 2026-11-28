<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatus;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Добавить блюдо в корзину (обычная POST-форма).
     */
    public function add(Dish $dish): RedirectResponse
    {
        if (!$dish->is_available) {
            return back()->withErrors(['cart' => 'Блюдо временно недоступно']);
        }

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $item = $cart->items()->where('dish_id', $dish->dish_id)->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            $cart->items()->create(['dish_id' => $dish->dish_id, 'quantity' => 1]);
        }

        return back()->with('success', "Блюдо «{$dish->name}» добавлено в корзину");
    }

    /**
     * Изменить количество позиции (plus / minus).
     */
    public function update(Request $request, int $itemId): RedirectResponse
    {
        $item = CartItem::where('cart_item_id', $itemId)->firstOrFail();

        if ($item->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $action = $request->string('action')->toString();

        if ($action === 'plus') {
            $item->increment('quantity');
        } elseif ($action === 'minus') {
            if ($item->quantity <= 1) {
                $item->delete();
            } else {
                $item->decrement('quantity');
            }
        }

        return back();
    }

    /**
     * Удалить позицию из корзины.
     */
    public function remove(int $itemId): RedirectResponse
    {
        $item = CartItem::where('cart_item_id', $itemId)->firstOrFail();

        if ($item->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $item->delete();

        return back()->with('success', 'Позиция удалена из корзины');
    }

    /**
     * Оформить заказ: проверить корзину, создать заказ, перенести позиции,
     * при оплате картой онлайн — создать платёж.
     */
    public function checkout(Request $request): RedirectResponse
    {
        $cart = Cart::with('items.dish')->where('user_id', Auth::id())->firstOrFail();

        // Корзина не пуста?
        if ($cart->items->isEmpty()) {
            return back()->withErrors(['cart' => 'Корзина пуста']);
        }

        // Все блюда доступны?
        foreach ($cart->items as $item) {
            if (!$item->dish->is_available) {
                return back()->withErrors(['cart' => "Блюдо «{$item->dish->name}» временно недоступно"]);
            }
        }

        $validated = $request->validate([
            'address_id' => 'sometimes|required|exists:addresses,address_id,user_id,' . Auth::id(),
            'city' => 'required_without:address_id|string|max:100',
            'street' => 'required_without:address_id|string|max:150',
            'house' => 'required_without:address_id|string|max:20',
            'flat' => 'nullable|string|max:20',
            'payment_method' => 'required|in:card_online,cash',
            'comment' => 'nullable|string',
        ]);

        // Адрес: выбран из сохранённых или создаём новый
        if (empty($validated['address_id'])) {
            $address = Address::create([
                'user_id' => Auth::id(),
                'city' => $validated['city'],
                'street' => $validated['street'],
                'house' => $validated['house'],
                'flat' => $validated['flat'] ?? null,
            ]);
            $addressId = $address->address_id;
        } else {
            $addressId = $validated['address_id'];
        }

        $statusNew = OrderStatus::where('code', 'new')->firstOrFail();

        // Итоговая сумма
        $total = $cart->items->sum(fn ($i) => $i->dish->price * $i->quantity);

        // Создаём заказ
        $order = Order::create([
            'user_id' => Auth::id(),
            'address_id' => $addressId,
            'status_id' => $statusNew->status_id,
            'delivery_price' => 0,
            'payment_method' => $validated['payment_method'],
            'comment' => $validated['comment'] ?? null,
        ]);

        // Переносим позиции корзины в заказ с фиксацией цены
        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->order_id,
                'dish_id' => $item->dish_id,
                'quantity' => $item->quantity,
                'price_at_order' => $item->dish->price,
            ]);
        }

        // Запись в историю статусов
        OrderStatusHistory::create([
            'order_id' => $order->order_id,
            'status_id' => $statusNew->status_id,
            'changed_at' => now(),
            'changed_by' => Auth::id(),
        ]);

        // Оплата картой онлайн — имитация успешной оплаты
        if ($validated['payment_method'] === 'card_online') {
            Payment::create([
                'order_id' => $order->order_id,
                'amount' => $total,
                'method' => 'card_online',
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        }

        // Очищаем корзину
        $cart->items()->delete();

        return redirect('/')->with('success', 'Заказ успешно оформлен!');
    }
}