@extends('layouts.app')
@section('title', 'Панель мастера')

@section('content')
<h1 class="mb-4 text-2xl font-semibold">Мои заявки</h1>

{{-- Вкладки-фильтры --}}
<nav class="mb-6 flex flex-wrap gap-2">
    @php
    $tabs = [
        '' => 'Все (' . $counts['all'] . ')',
        'Assigned' => 'Назначенные (' . $counts['assigned'] . ')',
        'InProgress' => 'В работе (' . $counts['inprogress'] . ')',
        'Completed' => 'Завершённые (' . $counts['completed'] . ')',
    ];
    @endphp
    @foreach ($tabs as $value => $label)
        <a href="{{ route('master.applications.index', $value ? ['status' => $value] : []) }}"
            class="rounded-full border px-4 py-1.5 text-sm transition
            {{ request('status', '') === $value
                ? 'border-slate-900 bg-slate-900 text-white'
                : 'border-slate-300 bg-white text-slate-600 hover:border-slate-500' }}">
            {{ $label }}
        </a>
    @endforeach
</nav>

@if ($applications->isEmpty())
    <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">
        Заявок нет. Они появятся здесь, когда администратор назначит вас мастером.
    </p>
@else
    <div class="grid gap-4 lg:grid-cols-2">
        @foreach ($applications as $application)
            <x-application-card :application="$application">
                @if ($application->status->value === 'Assigned')
                    <form method="POST" action="{{ route('master.applications.start', $application) }}">
                        @csrf @method('PATCH')
                        <button class="rounded-lg bg-sky-700 px-4 py-2 text-sm text-white transition hover:bg-sky-600">
                            Взять в работу
                        </button>
                    </form>
                @elseif ($application->status->value === 'InProgress')
                    <form method="POST" action="{{ route('master.applications.complete', $application) }}">
                        @csrf @method('PATCH')
                        <button class="rounded-lg bg-emerald-700 px-4 py-2 text-sm text-white transition hover:bg-emerald-600">
                            Завершить
                        </button>
                    </form>
                @else
                    <p class="text-sm text-slate-500">Заявка завершена.</p>
                @endif
            </x-application-card>
        @endforeach
    </div>
    <div class="mt-6">{{ $applications->links() }}</div>
@endif
@endsection