<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'АвтоМастер.РФ')</title>
    {{-- Подключаем Tailwind через CDN для быстрой стилизации --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

    {{-- Шапка сайта --}}
    <header class="bg-white shadow-sm ring-1 ring-slate-200">
        <div class="mx-auto max-w-5xl px-4 py-3 flex justify-between items-center">
            <a href="/" class="font-bold text-lg tracking-tight text-slate-900">
                АвтоМастер.РФ
            </a>
            
            @auth
                <div class="flex items-center gap-4">
                    <span class="text-sm text-slate-600">
                        {{ auth()->user()->full_name }} 
                        <span class="text-xs text-slate-400 uppercase">({{ auth()->user()->role }})</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800 hover:underline">
                            Выйти
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    {{-- Сообщение об успехе (например, "Заявка создана") --}}
    @if (session('success'))
        <div class="max-w-3xl px-4 pt-4 mx-auto">
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- Основной контент страницы --}}
    <main class="mx-auto max-w-5xl px-4 py-8">
        @yield('content')
    </main>

</body>
</html>