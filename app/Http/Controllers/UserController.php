<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Отображение формы регистрации
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Обработка регистрации нового пользователя
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Создаём пользователя (обычного, НЕ админа)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => false, // ← Новые пользователи НЕ являются админами
        ]);

        // Автоматический вход после регистрации
        Auth::login($user);

        // Перенаправляем на главную (админка защищена middleware)
        return redirect()
            ->route('home')
            ->with('success', '✅ Регистрация прошла успешно!');
    }

    /**
     * Отображение формы авторизации
     */
    public function loginForm()
    {
        // Если уже авторизован — перенаправляем по роли
        if (Auth::check()) {
            return Auth::user()->is_admin
                ? redirect()->route('admin.index')
                : redirect()->route('home');
        }

        return view('auth.login');
    }

    /**
     * Обработка авторизации
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Перенаправление по роли пользователя
            return Auth::user()->is_admin
                ? redirect()->intended(route('admin.index'))
                : redirect()->intended(route('home'));
        }

        return back()
            ->withErrors([
                'email' => 'Неверный email или пароль',
            ])
            ->onlyInput('email');
    }

    /**
     * Выход из системы
     */
    public function logout(Request $request)
    {
        // Сохраняем имя для сообщения (если пользователь авторизован)
        $userName = Auth::user()?->name;

        // Выполняем выход
        Auth::logout();

        // Инвалидируем сессию и регенерируем токен
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Редирект с сообщением
        $message = $userName ? "👋 До свидания, {$userName}!" : "Вы вышли из системы";
        
        return redirect()
            ->route('home')
            ->with('info', $message);
    }
}