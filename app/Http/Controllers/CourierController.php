<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\OrderStatusHistory;

class CourierController extends Controller
{
    /** Кабинет курьера: активные заказы + история доставок */
    public function index(Request $request)
    {
        $activeOrders = Order::with(['user', 'address', 'status', 'items.dish', 'payment'])
            ->where('courier_id', Auth::id())
            ->whereHas('status', fn($q) => $q->whereIn('code', ['cooking', 'delivering']))
            ->orderByDesc('created_at')
            ->get();

        $deliveredOrders = Order::with(['user', 'address', 'status', 'items.dish', 'payment'])
            ->where('courier_id', Auth::id())
            ->whereHas('status', fn($q) => $q->where('code', 'delivered'))
            ->orderByDesc('created_at')
            ->get();

        return view('courier.index', [
            'activeOrders'   => $activeOrders,
            'deliveredOrders' => $deliveredOrders,
        ]);
    }

    /** Подтвердить доставку заказа (меняет статус на delivered) */
    public function completeDelivery($orderId)
    {
        $order = Order::where('courier_id', Auth::id())
            ->where('order_id', $orderId)
            ->firstOrFail();

        $deliveredStatus = OrderStatus::where('code', 'delivered')->firstOrFail();

        $order->status_id = $deliveredStatus->status_id;
        $order->save();

        OrderStatusHistory::create([
            'order_id'   => $order->order_id,
            'status_id'  => $order->status_id,
            'changed_by' => Auth::id(),
        ]);

        // Если есть pending-платёж — помечаем paid
        if ($order->payment && $order->payment->status === 'pending') {
            $order->payment->update([
                'status'  => 'paid',
                'paid_at' => now(),
            ]);
        }

        return back()->with('success', 'Заказ #' . $order->order_id . ' успешно доставлен!');
    }
}