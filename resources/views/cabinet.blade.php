@extends('layouts.app')

@section('title', 'Особистий кабінет')

@section('content')
    <h1 class="text-3xl font-bold">Особистий кабінет</h1>

    <div class="card mt-6 flex flex-col gap-4 p-6 md:flex-row md:items-center">
        <div class="flex h-14 w-14 items-center justify-center rounded-full bg-indigo-600 text-xl font-bold text-white">
            {{ mb_substr($user->name, 0, 1) }}
        </div>
        <div>
            <p class="text-lg font-semibold">{{ $user->name }}</p>
            <p class="text-slate-500">{{ $user->email }}</p>
            <p class="text-sm text-slate-400">Роль: {{ $user->isAdmin() ? 'адміністратор' : 'користувач' }} · Зареєстровано {{ $user->created_at->format('d.m.Y') }}</p>
        </div>
    </div>

    <h2 class="mt-10 text-xl font-semibold">Мої заявки</h2>

    @if ($applications->isEmpty())
        <div class="card mt-4 p-8 text-center text-slate-500">
            Ви ще не подали жодної заявки. <a href="{{ route('items.index') }}" class="text-indigo-600 hover:underline">Перейти до каталогу</a>
        </div>
    @else
        <div class="card mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">Тренінг</th>
                        <th class="px-4 py-3 font-medium">Дата тренінгу</th>
                        <th class="px-4 py-3 font-medium">Дата подання</th>
                        <th class="px-4 py-3 font-medium">Статус</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($applications as $application)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route('items.show', $application->item) }}" class="font-medium text-indigo-600 hover:underline">{{ $application->item->title }}</a>
                                <div class="text-xs text-slate-400">{{ $application->item->category->name }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $application->item->starts_at->format('d.m.Y H:i') }}</td>
                            <td class="px-4 py-3">{{ $application->created_at->format('d.m.Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <span class="badge {{ $application->isActive() ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $application->statusLabel() }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if ($application->isActive())
                                    <form method="POST" action="{{ route('applications.destroy', $application) }}" data-confirm="Скасувати заявку?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-medium text-rose-600 hover:underline">Скасувати</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
