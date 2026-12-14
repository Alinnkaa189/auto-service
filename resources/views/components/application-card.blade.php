{{-- Компонент карточки заявки. Вызывается как <x-application-card :application="$app" /> --}}
@props(['application'])

<article class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 transition hover:shadow-md">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-xs uppercase tracking-wide text-slate-400">Заявка №{{ $application->id }}</p>
            <h3 class="truncate text-lg font-semibold">{{ $application->service->name }}</h3>
            <p class="mt-0.5 text-sm text-slate-600">
                {{ $application->branch->name }} · {{ $application->starts_at_formatted }}
            </p>
        </div>
        <span class="shrink-0 rounded-full border px-3 py-1 text-xs font-medium {{ $application->status->badgeClasses() }}">
            {{ $application->status->label() }}
        </span>
    </div>
    
    <dl class="mt-4 grid grid-cols-2 gap-y-1 text-sm text-slate-600 sm:grid-cols-3">
        <div><dt class="text-slate-400">Клиент</dt><dd>{{ $application->client->full_name }}</dd></div>
        <div><dt class="text-slate-400">Авто</dt><dd>{{ $application->car->mark }} {{ $application->car->model }}</dd></div>
        <div><dt class="text-slate-400">Оплата</dt><dd>{{ $application->payment_method === 'cash' ? 'Очно' : 'СБП' }}</dd></div>
        <div><dt class="text-slate-400">Мастер</dt><dd>{{ $application->master?->full_name ?? 'не назначен' }}</dd></div>
        <div><dt class="text-slate-400">Телефон</dt><dd>{{ $application->client->phone }}</dd></div>
    </dl>

    {{-- Слот для кнопок (передается из admin или master панели) --}}
    @if ($slot->isNotEmpty())
        <div class="mt-4 flex flex-wrap items-end gap-2">{{ $slot }}</div>
    @endif
</article>