@extends('layouts.app')

@section('title', 'Головна')

@section('content')
    <section class="overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-700 via-indigo-600 to-sky-500 px-6 py-12 text-white md:px-12">
        <p class="text-sm font-semibold uppercase tracking-widest text-indigo-100">Безпека в Інтернеті</p>
        <h1 class="mt-3 max-w-2xl text-3xl font-bold leading-tight md:text-5xl">Навчіться захищати себе та свої дані в мережі</h1>
        <p class="mt-4 max-w-2xl text-indigo-100">
            {{ config('app.name') }} — платформа безкоштовних тренінгів з кібербезпеки. Оберіть заняття про основні загрози,
            безпечні паролі чи захист облікових записів і подайте заявку на участь в один клік.
        </p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('items.index') }}" class="btn bg-white text-indigo-700 hover:bg-indigo-50">Перейти до каталогу</a>
            @guest
                <a href="{{ route('register') }}" class="btn border border-white/60 text-white hover:bg-white/10">Зареєструватися</a>
                <a href="{{ route('login') }}" class="btn border border-white/60 text-white hover:bg-white/10">Увійти</a>
            @else
                <a href="{{ route('cabinet') }}" class="btn border border-white/60 text-white hover:bg-white/10">Особистий кабінет</a>
            @endguest
        </div>
    </section>

    <section class="mt-10 grid gap-4 md:grid-cols-3">
        @foreach ($categories as $category)
            <a href="{{ route('items.index', ['category' => $category->slug]) }}" class="card p-5 transition hover:border-indigo-300">
                <div class="text-3xl">{{ ['threats' => '⚠', 'passwords' => '🔑', 'accounts' => '🔒'][$category->slug] ?? '🛡' }}</div>
                <h2 class="mt-2 font-semibold">{{ $category->name }}</h2>
                <p class="text-sm text-slate-500">Опублікованих тренінгів: {{ $category->items_count }}</p>
            </a>
        @endforeach
    </section>

    <section class="mt-12">
        <div class="flex items-end justify-between">
            <h2 class="text-2xl font-bold">Найближчі тренінги</h2>
            <a href="{{ route('items.index') }}" class="text-sm font-medium text-indigo-600 hover:underline">Усі тренінги →</a>
        </div>
        @if ($items->isEmpty())
            <p class="mt-6 text-slate-500">Найближчим часом тренінгів не заплановано.</p>
        @else
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($items as $item)
                    @include('partials.item-card', ['item' => $item])
                @endforeach
            </div>
        @endif
    </section>
@endsection
