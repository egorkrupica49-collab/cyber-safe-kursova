@extends('layouts.admin')

@section('title', $item->title)

@section('admin')
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <span class="badge bg-indigo-50 text-indigo-700">{{ $item->category->name }}</span>
            <span class="badge bg-slate-100 text-slate-700">{{ $item->statusLabel() }}</span>
            <h1 class="mt-2 text-2xl font-bold">{{ $item->title }}</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.items.edit', $item) }}" class="btn btn-primary">Редагувати</a>
            <a href="{{ route('admin.items.applications', $item) }}" class="btn btn-secondary">Заявки</a>
        </div>
    </div>

    <div class="mt-6 grid gap-6 md:grid-cols-3">
        <div class="card p-6 md:col-span-2">
            @if ($item->imageUrl())
                <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="mb-4 h-56 w-full rounded-lg object-cover">
            @endif
            <p class="whitespace-pre-line text-slate-700">{{ $item->description }}</p>
        </div>
        <dl class="card space-y-3 p-6 text-sm">
            <div><dt class="text-slate-500">Початок</dt><dd class="font-medium">{{ $item->starts_at->format('d.m.Y H:i') }}</dd></div>
            <div><dt class="text-slate-500">Завершення</dt><dd class="font-medium">{{ $item->ends_at->format('d.m.Y H:i') }}</dd></div>
            <div><dt class="text-slate-500">Місткість</dt><dd class="font-medium">{{ $item->capacity }}</dd></div>
            <div><dt class="text-slate-500">Активні / усі заявки</dt><dd class="font-medium">{{ $item->active_applications_count }} / {{ $item->applications_count }}</dd></div>
            <div><dt class="text-slate-500">Вільних місць</dt><dd class="font-medium">{{ $item->availableSeats() }}</dd></div>
            <div><dt class="text-slate-500">Автор</dt><dd class="font-medium">{{ $item->author->name }}</dd></div>
            <div><dt class="text-slate-500">Створено</dt><dd class="font-medium">{{ $item->created_at->format('d.m.Y H:i') }}</dd></div>
        </dl>
    </div>
@endsection
