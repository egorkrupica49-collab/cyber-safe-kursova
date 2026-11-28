@extends('layouts.app')

@section('title', $item->title)

@section('content')
    <a href="{{ route('items.index') }}" class="text-sm text-indigo-600 hover:underline">← До каталогу</a>

    <div class="mt-4 grid gap-8 lg:grid-cols-3">
        <article class="lg:col-span-2">
            @if ($item->imageUrl())
                <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="h-72 w-full rounded-2xl object-cover">
            @else
                <div class="flex h-72 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 via-violet-500 to-sky-500 text-7xl text-white">
                    {{ ['threats' => '⚠', 'passwords' => '🔑', 'accounts' => '🔒'][$item->category->slug] ?? '🛡' }}
                </div>
            @endif
            <span class="badge mt-6 bg-indigo-50 text-indigo-700">{{ $item->category->name }}</span>
            @unless ($item->isPublished())
                <span class="badge mt-6 bg-amber-100 text-amber-800">{{ $item->statusLabel() }}</span>
            @endunless
            <h1 class="mt-3 text-3xl font-bold">{{ $item->title }}</h1>
            <div class="mt-4 whitespace-pre-line leading-relaxed text-slate-700">{{ $item->description }}</div>
        </article>

        <aside class="card h-fit p-6">
            <h2 class="text-lg font-semibold">Інформація</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Початок</dt><dd class="font-medium">{{ $item->starts_at->format('d.m.Y H:i') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Завершення</dt><dd class="font-medium">{{ $item->ends_at->format('d.m.Y H:i') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Максимум місць</dt><dd class="font-medium">{{ $item->capacity }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Активних заявок</dt><dd class="font-medium">{{ $item->activeCount() }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Вільних місць</dt><dd class="font-semibold {{ $item->availableSeats() === 0 ? 'text-rose-600' : 'text-emerald-600' }}">{{ $item->availableSeats() }}</dd></div>
            </dl>

            <div class="mt-6">
                @guest
                    <p class="text-sm text-slate-600">Щоб записатися на тренінг, <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">увійдіть</a> або <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">зареєструйтеся</a>.</p>
                @else
                    @if ($userApplication && $userApplication->isActive())
                        <p class="mb-3 rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-800">Ви записані на цей тренінг.</p>
                        <form method="POST" action="{{ route('applications.destroy', $userApplication) }}" data-confirm="Скасувати заявку на тренінг?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-full">Скасувати заявку</button>
                        </form>
                    @elseif (! $item->isPublished())
                        <p class="text-sm text-slate-500">Запис на цей тренінг недоступний.</p>
                    @elseif ($item->hasStarted())
                        <p class="text-sm text-slate-500">Тренінг уже розпочався, запис закрито.</p>
                    @elseif ($item->availableSeats() === 0)
                        <p class="rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-700">Усі місця зайнято.</p>
                    @else
                        <form method="POST" action="{{ route('applications.store', $item) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary w-full">Подати заявку</button>
                        </form>
                    @endif
                @endguest
            </div>
        </aside>
    </div>
@endsection
