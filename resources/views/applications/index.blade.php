@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Мои заявки</h1>
    <a href="{{ route('applications.create') }}" class="bg-slate-900 text-white px-4 py-2 rounded-lg">+ Создать</a>
</div>
@if($applications->isEmpty())
    <p class="bg-white p-6 rounded-2xl">У вас пока нет заявок.</p>
@else
    <div class="space-y-4">
        @foreach($applications as $app)
            <div class="bg-white p-4 rounded-2xl flex justify-between items-center">
                <div>
                    <div class="font-bold"><a href="{{ route('applications.show', $app) }}">{{ $app->service->name }} (№{{ $app->id }})</a></div>
                    <div class="text-sm text-slate-500">{{ $app->branch->name }} | {{ $app->starts_at->format('d.m.Y H:i') }}</div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $app->status->badgeClasses() }}">{{ $app->status->label() }}</span>
            </div>
        @endforeach
    </div>
@endif
@endsection