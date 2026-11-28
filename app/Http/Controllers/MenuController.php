<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Dish;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MenuController extends Controller
{
    /**
     * Главная страница — каталог меню с фильтрами, поиском и виджетом корзины.
     */
    public function index(Request $request): View
    {
        // 1. Категории для фильтров-кнопок
        $categories = Category::orderBy('sort_order')->get();

        // 2. Блюда с фильтрацией по категории и поиском
        $query = Dish::with(['category', 'reviews'])
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->filled('search'), fn ($q) => $q->where(function ($sq) use ($request) {
                $sq->where('name', 'LIKE', "%{$request->search}%")
                    ->orWhere('description', 'LIKE', "%{$request->search}%");
            }));

        $dishes = $query->get();

        // 3. Данные только для авторизованного клиента
        $cart = null;
        $addresses = collect();
        $activeOrder = null;

        if (Auth::check() && Auth::user()->role->code === 'client') {
            $cart = Cart::with('items.dish')->where('user_id', Auth::id())->first();
            $addresses = Address::where('user_id', Auth::id())->get();
            $activeOrder = Order::with(['items.dish', 'status', 'address'])
                ->where('user_id', Auth::id())
                ->whereHas('status', fn ($q) => $q->whereNotIn('code', ['delivered', 'cancelled']))
                ->latest('created_at')
                ->first();
        }

        return view('menu.index', compact('categories', 'dishes', 'cart', 'addresses', 'activeOrder'));
    }
}