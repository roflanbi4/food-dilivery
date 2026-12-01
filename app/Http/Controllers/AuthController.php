<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\Role;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return $this->showAuthPage('login');
    }

    public function showRegister()
    {
        return $this->showAuthPage('register');
    }

    /** Общая страница входа/регистрации с отзывами */
    protected function showAuthPage(string $activeTab)
    {
        $reviews = Review::with('user', 'dish')->orderByDesc('created_at')->take(5)->get();
        $avgRating = Review::avg('rating') ?? 0;
        $reviewsCount = Review::count();
        $dishesWithReviews = Dish::with(['reviews.user'])->get();

        return view('auth.login', [
            'activeTab'      => $activeTab,
            'reviews'        => $reviews,
            'avgRating'      => round($avgRating, 1),
            'reviewsCount'   => $reviewsCount,
            'dishesWithReviews'=> $dishesWithReviews,
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return back()->withErrors(['email' => 'Неверный email или пароль'])->withInput($request->only('email'));
        }

        if (!Auth::user()->is_active) {
            Auth::logout();
            return back()->withErrors(['email' => 'Учётная запись заблокирована'])->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        $roleCode = Auth::user()->role->code;

        if ($roleCode === 'admin') {
            return redirect('/admin');
        }
        if ($roleCode === 'manager') {
            return redirect('/manager');
        }
        if ($roleCode === 'courier') {
            return redirect('/courier');
        }

        return redirect('/');
    }

    public function register(Request $request)
    {
        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['required', 'unique:users,phone'],
            'password' => ['required', 'min:6', 'confirmed'],
        ]);

        $clientRole = Role::where('code', 'client')->first();

        $user = User::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role_id' => $clientRole->role_id,
            'is_active' => true,
        ]);

        Auth::login($user);

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
