<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Если пользователь не авторизован — редирект на вход
        if (!Auth::check()) {
            return redirect()->route('login.create');
        }

        // 2. Если пользователь — админ (is_admin = 1), пропускаем дальше
        if (Auth::user()->is_admin) {
            return $next($request);
        }

        // 3. Если пользователь НЕ админ (is_admin = 0):
        //    - Разрешаем только GET-запросы (просмотр)
        //    - Блокируем POST/PUT/PATCH/DELETE (изменение данных)
        if ($request->isMethod('get')) {
            // Передаем флаг в представление, чтобы скрыть кнопки редактирования
            $request->attributes->set('is_admin', false);
            return $next($request);
        }

        // Блокируем попытки изменить данные
        abort(403, 'Доступ запрещён. У вас нет прав для выполнения этого действия.');
    }
}