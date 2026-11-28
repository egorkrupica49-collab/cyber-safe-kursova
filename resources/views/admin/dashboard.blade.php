@extends('layouts.admin')

@section('title', 'Адміністративна панель')

@section('admin')
    <h1 class="text-2xl font-bold">Адміністративна панель</h1>
    <p class="mt-1 text-slate-500">Вітаємо, {{ auth()->user()->name }}! Тут можна керувати тренінгами та переглядати заявки.</p>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <a href="{{ route('admin.items.create') }}" class="card p-5 transition hover:border-indigo-300">
            <p class="text-sm text-slate-500">Новий запис</p>
            <p class="mt-1 font-semibold text-indigo-700">+ Створити тренінг</p>
        </a>
        <a href="{{ route('admin.items.index') }}" class="card p-5 transition hover:border-indigo-300">
            <p class="text-sm text-slate-500">Майбутні опубліковані</p>
            <p class="mt-1 text-2xl font-bold">{{ $upcoming }}</p>
        </a>
        <a href="{{ route('admin.items.index') }}" class="card p-5 transition hover:border-indigo-300">
            <p class="text-sm text-slate-500">Чернетки</p>
            <p class="mt-1 text-2xl font-bold">{{ $drafts }}</p>
        </a>
    </div>

    <h2 class="mt-8 text-lg font-semibold">Останні заявки</h2>
    <div class="card mt-3 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-medium">Користувач</th>
                    <th class="px-4 py-3 font-medium">Тренінг</th>
                    <th class="px-4 py-3 font-medium">Дата</th>
                    <th class="px-4 py-3 font-medium">Статус</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($latest as $application)
                    <tr>
                        <td class="px-4 py-3">{{ $application->user->name }}</td>
                        <td class="px-4 py-3"><a href="{{ route('admin.items.applications', $application->item) }}" class="text-indigo-600 hover:underline">{{ $application->item->title }}</a></td>
                        <td class="px-4 py-3">{{ $application->created_at->format('d.m.Y H:i') }}</td>
                        <td class="px-4 py-3"><span class="badge {{ $application->isActive() ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $application->statusLabel() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Заявок поки немає.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
