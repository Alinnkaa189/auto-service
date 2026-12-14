@extends('layouts.app')
@section('title', 'Панель администратора')

@section('content')
<h1 class="mb-6 text-2xl font-semibold">Все заявки</h1>

{{-- Форма фильтра (GET, чтобы фильтр оставался в URL) --}}
<form method="GET" action="{{ route('admin.applications.index') }}"
    class="mb-6 grid grid-cols-1 gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 sm:grid-cols-2 lg:grid-cols-3">
    <label class="block text-sm">
        <span class="mb-1 block text-slate-500">Статус</span>
        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            <option value="">Все</option>
            @foreach ($statuses as $option)
                <option value="{{ $option['value'] }}" @selected(request('status') === $option['value'])>
                    {{ $option['label'] }}
                </option>
            @endforeach
        </select>
    </label>
    
    <label class="block text-sm">
        <span class="mb-1 block text-slate-500">Услуга</span>
        <select name="service_id" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            <option value="">Все</option>
            @foreach ($services as $service)
                <option value="{{ $service->id }}" @selected(request('service_id') == $service->id)>{{ $service->name }}</option>
            @endforeach
        </select>
    </label>
    
    <label class="block text-sm">
        <span class="mb-1 block text-slate-500">Мастер</span>
        <select name="master_id" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            <option value="">Все</option>
            @foreach ($masters as $master)
                <option value="{{ $master->id }}" @selected(request('master_id') == $master->id)>{{ $master->full_name }}</option>
            @endforeach
        </select>
    </label>
    
    <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-3">
        <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700">
            Фильтровать
        </button>
        <a href="{{ route('admin.applications.index') }}" class="text-sm text-slate-500 hover:underline">Сбросить</a>
    </div>
</form>

@if ($applications->isEmpty())
    <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">
        Заявок по выбранным фильтрам нет.
    </p>
@else
    <div class="grid gap-4 lg:grid-cols-2">
        @foreach ($applications as $application)
            <x-application-card :application="$application">
                @if ($application->status->value === 'New')
                    {{-- Назначение мастера --}}
                    <form method="POST" action="{{ route('admin.applications.assign', $application) }}" class="flex flex-wrap items-end gap-2">
                        @csrf
                        @method('PATCH')
                        <label class="text-sm">
                            <span class="mb-1 block text-slate-500">Мастер</span>
                            <select name="master_id" class="rounded-lg border border-slate-300 px-3 py-2">
                                <option value="">— выберите —</option>
                                @foreach ($masters->where('is_active', true) as $master)
                                    <option value="{{ $master->id }}">{{ $master->full_name }}</option>
                                @endforeach
                            </select>
                        </label>
                        <button class="rounded-lg bg-emerald-700 px-3 py-2 text-sm text-white transition hover:bg-emerald-600">
                            Назначить
                        </button>
                    </form>
                @else
                    {{-- Смена статуса --}}
                    <form method="POST" action="{{ route('admin.applications.status', $application) }}" class="flex flex-wrap items-end gap-2">
                        @csrf
                        @method('PATCH')
                        <label class="text-sm">
                            <span class="mb-1 block text-slate-500">Новый статус</span>
                            <select name="status" class="rounded-lg border border-slate-300 px-3 py-2">
                                @foreach ($application->status->allowedTransitions() as $next)
                                    <option value="{{ $next->value }}">{{ $next->label() }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="text-sm">
                            <span class="mb-1 block text-slate-500">Комментарий</span>
                            <input type="text" name="comment" class="rounded-lg border border-slate-300 px-3 py-2" maxlength="500">
                        </label>
                        <button class="rounded-lg bg-slate-900 px-3 py-2 text-sm text-white transition hover:bg-slate-700">
                            Применить
                        </button>
                    </form>
                @endif
            </x-application-card>
        @endforeach
    </div>
@endif
@endsection