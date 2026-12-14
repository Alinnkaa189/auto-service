@extends('layouts.app')

@section('title', 'Заявка #' . $application->id)

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-2xl shadow-sm ring-1 ring-slate-200">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Заявка #{{ $application->id }}</h1>
        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $application->status->badgeClasses() }}">
            {{ $application->status->label() }}
        </span>
    </div>

    <div class="space-y-4 text-slate-700">
        <p><strong>Услуга:</strong> {{ $application->service->name }}</p>
        <p><strong>Филиал:</strong> {{ $application->branch->name }} ({{ $application->branch->address }})</p>
        <p><strong>Дата визита:</strong> {{ $application->starts_at->format('d.m.Y H:i') }}</p>
        <p><strong>Автомобиль:</strong> {{ $application->car->mark }} {{ $application->car->model }}</p>
        <p><strong>Оплата:</strong> {{ $application->payment_method === 'cash' ? 'Наличными' : 'СБП' }}</p>
        <p><strong>Комментарий:</strong> {{ $application->comment ?? 'Нет' }}</p>
        
        @if($application->master)
            <p><strong>Мастер:</strong> {{ $application->master->full_name }}</p>
        @endif
    </div>

    <div class="mt-6 pt-6 border-t border-slate-200 flex items-center gap-4">
        {{-- Кнопка "Оставить отзыв" (появится, только если заявка выполнена и еще нет отзыва) --}}
        @can('review', $application)
            <a href="{{ route('reviews.create', $application) }}" 
               class="rounded-lg bg-sky-700 px-3 py-1.5 text-sm text-white hover:bg-sky-600">
                Оставить отзыв
            </a>
        @endcan

        <a href="{{ route('applications.index') }}" class="text-slate-600 hover:text-slate-900">
            &larr; Назад к списку
        </a>
    </div>
</div>
@endsection