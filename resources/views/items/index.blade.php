@extends('layouts.app')

@section('title', 'Каталог тренінгів')

@section('content')
    <h1 class="text-3xl font-bold">Каталог тренінгів</h1>
    <p class="mt-2 text-slate-600">Знайдіть заняття за назвою, категорією або датою проведення.</p>

    <form method="GET" action="{{ route('items.index') }}" class="card mt-6 grid gap-4 p-5 md:grid-cols-5">
        <div class="md:col-span-2">
            <label for="q" class="label">Пошук за назвою</label>
            <input type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Наприклад, фішинг" class="field">
        </div>
        <div>
            <label for="category" class="label">Категорія</label>
            <select id="category" name="category" class="field">
                <option value="">Усі категорії</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="date_from" class="label">Дата від</label>
            <input type="date" id="date_from" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="field">
        </div>
        <div>
            <label for="date_to" class="label">Дата до</label>
            <input type="date" id="date_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="field">
        </div>
        <div class="flex gap-3 md:col-span-5">
            <button type="submit" class="btn btn-primary">Знайти</button>
            <a href="{{ route('items.index') }}" class="btn btn-secondary">Скинути фільтри</a>
        </div>
        @if ($errors->any())
            <div class="text-sm text-rose-600 md:col-span-5">{{ $errors->first() }}</div>
        @endif
    </form>

    <p class="mt-6 text-sm text-slate-500">Знайдено тренінгів: {{ $items->total() }}</p>

    @if ($items->isEmpty())
        <div class="card mt-4 p-10 text-center">
            <p class="text-lg font-semibold">Нічого не знайдено</p>
            <p class="mt-1 text-slate-500">Спробуйте змінити параметри пошуку або скинути фільтри.</p>
        </div>
    @else
        <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($items as $item)
                @include('partials.item-card', ['item' => $item])
            @endforeach
        </div>
        <div class="mt-8">
            {{ $items->links() }}
        </div>
    @endif
@endsection
