<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\OrderStatusHistory;
use App\Models\User;
use App\Models\Dish;

class ManagerController extends Controller
{
    /** Менеджерская панель: заказы, меню (стоп-лист) и аналитика */
    public function index(Request $request)
    {
        $statuses = OrderStatus::all();
        $statusId = $request->query('status_id');

        $orders = Order::with(['user', 'address', 'status', 'courier', 'items.dish', 'payment'])
            ->orderByDesc('created_at');

        if ($statusId) {
            $orders->where('status_id', $statusId);
        }
        $orders = $orders->get();

        $couriers = User::whereHas('role', fn($q) => $q->where('code', 'courier'))
            ->where('is_active', true)
            ->get();

        $dishes = Dish::with('category')->orderBy('category_id')->get();

        $totalRevenue    = 0;
        $deliveredCount  = 0;
        $activeOrdersCount = 0;

        foreach ($orders as $order) {
            $code = $order->status->code ?? '';

            if ($code === 'delivered') {
                $deliveredCount++;
                $totalRevenue += $order->items->sum(function ($item) {
                    return $item->price_at_order * $item->quantity;
                }) + ($order->delivery_price ?? 0);
            }

            if (in_array($code, ['new', 'cooking', 'delivering'])) {
                $activeOrdersCount++;
            }
        }

        $avgCheck = $deliveredCount > 0 ? round($totalRevenue / $deliveredCount, 2) : 0;

        return view('manager.index', [
            'statuses'          => $statuses,
            'orders'            => $orders,
            'couriers'          => $couriers,
            'dishes'            => $dishes,
            'totalRevenue'      => $totalRevenue,
            'deliveredCount'    => $deliveredCount,
            'avgCheck'          => $avgCheck,
            'activeOrdersCount' => $activeOrdersCount,
        ]);
    }

    /** Обновить статус заказа (и при необходимости назначить курьера / указать причину отмены) */
    public function updateOrderStatus(Request $request, $orderId)
    {
        $validated = $request->validate([
            'status_id' => 'required|exists:order_statuses,status_id',
            'courier_id' => 'nullable|exists:users,user_id',
            'cancel_reason' => 'nullable|string|max:500',
        ]);

        $order = Order::where('order_id', $orderId)->firstOrFail();

        $order->status_id = $validated['status_id'];

        if ($request->filled('courier_id')) {
            $order->courier_id = $request->courier_id;
        }

        if ($request->filled('cancel_reason')) {
            $order->comment = $request->cancel_reason;
        }

        $order->save();

        OrderStatusHistory::create([
            'order_id'   => $order->order_id,
            'status_id'  => $order->status_id,
            'changed_by' => Auth::id(),
            'changed_at' => now(),
        ]);

        return back()->with('success', 'Статус заказа #' . $order->order_id . ' обновлён');
    }

    /** Переключить доступность блюда (стоп-лист / в наличии) */
    public function toggleDishAvailability($dishId)
    {
        $dish = Dish::where('dish_id', $dishId)->firstOrFail();

        $dish->is_available = !$dish->is_available;
        $dish->save();

        return back()->with('success', "Наличие блюда «{$dish->name}» обновлено");
    }
}