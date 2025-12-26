<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class LoginController extends Controller
{

    public function render()
    {
        return Inertia::render('auth.login');
    }
    
    public function login(Request $request)
    {

        $user_validate = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ], [
            'email.required' => 'Введите email',
            'email.email' => 'Введите корректный email',
            'password.required' => 'Введите пароль',
            'password.min' => 'Пароль должен содержать минимум 8 символов',
        ]);

        if (Auth::attempt($user_validate, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('index'))
                ->with('success', 'Авторизация успешна!');
        }


        return back()
            ->withErrors([
                'email' => 'Неверный email или пароль',
            ])
            ->withInput($request->only('email', 'remember'));
    }


    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Вы успешно вышли из системы');
    }
}
