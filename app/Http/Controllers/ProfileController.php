<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Address;
use App\Models\Order;
use App\Models\Review;

class ProfileController extends Controller
{
    /** Вывод профиля клиента */
    public function index()
    {
        $user = Auth::user();
        $addresses = Address::where('user_id', Auth::id())->get();
        $orders = Order::with(['items.dish', 'status', 'address', 'payment', 'courier'])
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();
        $reviewedOrderIds = Review::where('user_id', Auth::id())
            ->pluck('order_id')
            ->toArray();

        return view('profile.index', compact(
            'user', 'addresses', 'orders', 'reviewedOrderIds'
        ));
    }

    /** Обновление данных профиля (full_name, phone) */
    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:150',
            'phone'     => ['required', 'string', 'max:20',
                'unique:users,phone,' . Auth::id() . ',user_id'],
        ]);

        $user = Auth::user();
        $user->full_name = $data['full_name'];
        $user->phone = $data['phone'];
        $user->save();

        return back()->with('success', 'Профиль обновлён');
    }

    /** Добавление нового адреса */
    public function storeAddress(Request $request)
    {
        $data = $request->validate([
            'city'     => 'required|string|max:100',
            'street'   => 'required|string|max:150',
            'house'    => 'required|string|max:20',
            'flat'     => 'nullable|string|max:20',
            'comment'  => 'nullable|string',
        ]);

        Address::create([
            'user_id'    => Auth::id(),
            'city'       => $data['city'],
            'street'     => $data['street'],
            'house'      => $data['house'],
            'flat'       => $data['flat'] ?? null,
            'comment'    => $data['comment'] ?? null,
        ]);

        return back()->with('success', 'Адрес добавлен');
    }

    /** Удаление адреса */
    public function deleteAddress($id)
    {
        $address = Address::where('user_id', Auth::id())
            ->where('address_id', $id)
            ->firstOrFail();

        try {
            $address->delete();
            return back()->with('success', 'Адрес удалён');
        } catch (\Exception $e) {
            return back()->with('error', 'Нельзя удалить адрес, который используется в заказах');
        }
    }

    /** Сохранение отзыва к выполненному заказу */
    public function storeReview(Request $request, $orderId)
    {
        $order = Order::with(['items', 'status'])
            ->where('user_id', Auth::id())
            ->where('order_id', $orderId)
            ->firstOrFail();

        // Доступен только для доставленных заказов, без отзыва
        if ($order->status->code !== 'delivered') {
            return back()->with('error', 'Отзыв можно оставить только к доставленным заказам');
        }
        if (Review::where('order_id', $order->order_id)->exists()) {
            return back()->with('error', 'Отзыв уже оставлен для этого заказа');
        }

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        // Создаём отзыв для каждого уникального блюда из заказа
        $dishIds = $order->items->pluck('dish_id')->unique();

        foreach ($dishIds as $dishId) {
            Review::create([
                'user_id'      => Auth::id(),
                'order_id'     => $order->order_id,
                'dish_id'      => $dishId,
                'rating'       => $data['rating'],
                'comment'      => $data['comment'] ?? null,
                'created_at'   => now(),
            ]);
        }

        return back()->with('success', 'Отзыв сохранён!');
    }
}