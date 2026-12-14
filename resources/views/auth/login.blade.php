@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-md bg-white p-6 rounded-2xl shadow-sm ring-1 ring-slate-200">
    <h1 class="mb-4 text-2xl font-semibold">Вход</h1>
    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium">Логин</label>
            <input name="login" value="{{ old('login') }}" class="w-full rounded-lg border px-3 py-2" required autofocus>
            @error('login') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium">Пароль</label>
            <input type="password" name="password" class="w-full rounded-lg border px-3 py-2" required>
            @error('password') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <button class="w-full bg-slate-900 text-white rounded-lg px-4 py-2">Войти</button>
    </form>
    <p class="mt-4 text-center text-sm"><a href="{{ route('register') }}" class="text-sky-700">Регистрация</a></p>
</div>
@endsection