@extends('layouts.admin')

@section('title', 'Статистика')

@section('admin')
    <h1 class="text-2xl font-bold">Статистика</h1>

    @php
        $cards = [
            ['Усього тренінгів', $stats['items'], 'text-slate-800'],
            ['Опубліковано', $stats['published'], 'text-indigo-700'],
            ['Користувачів', $stats['users'], 'text-sky-700'],
            ['Активних заявок', $stats['active'], 'text-emerald-700'],
            ['Скасованих заявок', $stats['cancelled'], 'text-rose-700'],
        ];
    @endphp

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ($cards as [$label, $value, $color])
            <div class="card p-5">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-3xl font-bold {{ $color }}">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="mt-8 text-lg font-semibold">Топ-5 тренінгів за кількістю активних заявок</h2>
    <div class="card mt-3 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-medium">#</th>
                    <th class="px-4 py-3 font-medium">Тренінг</th>
                    <th class="px-4 py-3 font-medium">Категорія</th>
                    <th class="px-4 py-3 font-medium">Активні заявки</th>
                    <th class="px-4 py-3 font-medium">Заповненість</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($top as $index => $item)
                    @php $percent = $item->capacity ? round($item->active_applications_count / $item->capacity * 100) : 0; @endphp
                    <tr>
                        <td class="px-4 py-3">{{ $index + 1 }}</td>
                        <td class="px-4 py-3"><a href="{{ route('admin.items.applications', $item) }}" class="text-indigo-600 hover:underline">{{ $item->title }}</a></td>
                        <td class="px-4 py-3">{{ $item->category->name }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $item->active_applications_count }} / {{ $item->capacity }}</td>
                        <td class="px-4 py-3">
                            <div class="h-2 w-32 rounded-full bg-slate-200">
                                <div class="h-2 rounded-full bg-indigo-600" style="width: {{ min(100, $percent) }}%"></div>
                            </div>
                            <span class="text-xs text-slate-500">{{ $percent }}%</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
