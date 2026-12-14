@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-md bg-white p-6 rounded-2xl shadow-sm ring-1 ring-slate-200">
    <h1 class="mb-4 text-2xl font-semibold">Регистрация</h1>
    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf
        @foreach(['login' => 'Логин', 'full_name' => 'ФИО', 'phone' => 'Телефон', 'email' => 'Email', 'password' => 'Пароль', 'password_confirmation' => 'Повтор пароля'] as $name => $label)
        <div>
            <label class="block text-sm font-medium">{{ $label }}</label>
            <input name="{{ $name }}" type="{{ str_contains($name, 'password') ? 'password' : 'text' }}" class="w-full rounded-lg border px-3 py-2" required>
            @error($name) <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        @endforeach
        <button class="w-full bg-slate-900 text-white rounded-lg px-4 py-2">Зарегистрироваться</button>
    </form>
</div>
@endsection