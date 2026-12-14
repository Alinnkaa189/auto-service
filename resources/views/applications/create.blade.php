@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-xl bg-white p-6 rounded-2xl">
    <h1 class="text-2xl font-semibold mb-4">Новая заявка</h1>
    <form method="POST" action="{{ route('applications.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm">Филиал</label>
            <select name="branch_id" class="w-full rounded-lg border px-3 py-2" required>
                <option value="">— выберите —</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm">Услуга</label>
            <select name="service_id" class="w-full rounded-lg border px-3 py-2" required>
                <option value="">— выберите —</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm">Марка и модель авто</label>
            <div class="flex gap-2">
                <input name="mark" placeholder="Марка" class="w-1/2 rounded-lg border px-3 py-2">
                <input name="model" placeholder="Модель" class="w-1/2 rounded-lg border px-3 py-2">
            </div>
        </div>
        <div>
            <label class="block text-sm">Дата</label>
            <input type="datetime-local" name="starts_at" class="w-full rounded-lg border px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm">Оплата</label>
            <select name="payment_method" class="w-full rounded-lg border px-3 py-2">
                <option value="cash">Наличными</option>
                <option value="sbp">СБП</option>
            </select>
        </div>
        <button class="w-full bg-slate-900 text-white rounded-lg px-4 py-2">Отправить</button>
    </form>
</div>
@endsection