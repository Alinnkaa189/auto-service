<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'login' => $request->string('login')->toString(),
            'full_name' => $request->string('full_name')->toString(),
            'phone' => $request->string('phone')->toString(),
            'email' => $request->string('email')->toString(),
            'password' => Hash::make($request->string('password')->toString()),
            'role' => 'client',
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('applications.index')->with('success', 'Добро пожаловать, ' . $user->full_name . '!');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('login', 'password');

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('login'))->withErrors(['login' => 'Неверный логин или пароль.']);
        }

        if (! Auth::user()->is_active) {
            Auth::logout();
            return back()->withErrors(['login' => 'Учётная запись деактивирована.']);
        }

        $request->session()->regenerate();
        return redirect()->intended($this->homeUrlFor(Auth::user()));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Вы вышли из системы.');
    }

    public static function homeUrlFor(User $user): string
    {
        return match ($user->role) {
            'admin' => '/admin/applications',
            'master' => '/master/applications',
            default => '/applications',
        };
    }
}