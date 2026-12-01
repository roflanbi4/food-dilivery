<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Role;
use App\Models\Category;
use App\Models\Dish;

class AdminController extends Controller
{
    /** Админ-панель: пользователи, роли, категории, блюда */
    public function index(Request $request)
    {
        $users = User::with('role')->orderBy('user_id')->get();
        $roles = Role::all();
        $categories = Category::orderBy('sort_order')->get();
        $dishes = Dish::with('category')->orderBy('dish_id')->get();

        return view('admin.index', [
            'users'      => $users,
            'roles'      => $roles,
            'categories' => $categories,
            'dishes'     => $dishes,
        ]);
    }

    /** Обновить роль и активность пользователя */
    public function updateUser(Request $request, $userId)
    {
        $user = User::where('user_id', $userId)->firstOrFail();

        if ($user->user_id === Auth::id()) {
            return back()->with('error', 'Нельзя изменять самого себя');
        }

        $validated = $request->validate([
            'role_id'    => 'required|exists:roles,role_id',
            'is_active'  => 'nullable|boolean',
        ]);

        $user->role_id = $validated['role_id'];
        $user->is_active = $request->has('is_active');
        $user->save();

        return back()->with('success', 'Данные пользователя обновлены');
    }

    /** Добавить категорию */
    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:100',
            'sort_order' => 'nullable|integer',
        ]);

        Category::create($validated);

        return back()->with('success', 'Категория добавлена');
    }

    /** Добавить блюдо в меню */
    public function storeDish(Request $request)
    {
        $validated = $request->validate([
            'category_id'  => 'required|exists:categories,category_id',
            'name'         => 'required|string|max:100',
            'description'  => 'nullable|string',
            'price'        => 'required|numeric|min:1',
            'weight_g'     => 'nullable|integer',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        unset($validated['image']);

        $imagePath = 'dishes/cheeseburger.jpg'; // дефолтное изображение

        if ($request->hasFile('image')) {
            $filename = time() . '_' . $request->file('image')->getClientOriginalName();

            $destination = public_path('images/dishes');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $request->file('image')->move($destination, $filename);
            $imagePath = 'dishes/' . $filename;
        }

        $dish = Dish::create(array_merge($validated, [
            'is_available' => true,
            'image_url'    => $imagePath,
        ]));

        return back()->with('success', 'Блюдо добавлено в меню');
    }
}