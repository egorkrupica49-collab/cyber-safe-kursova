@extends('layouts.admin')

@section('title', 'Заявки на тренінг')

@section('admin')
    <a href="{{ route('admin.items.index') }}" class="text-sm text-indigo-600 hover:underline">← До списку тренінгів</a>
    <h1 class="mt-2 text-2xl font-bold">Заявки: {{ $item->title }}</h1>
    <p class="mt-1 text-slate-500">Активних заявок: {{ $item->active_applications_count }} з {{ $item->capacity }} · вільних місць: {{ $item->availableSeats() }}</p>

    <div class="card mt-6 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-medium">#</th>
                    <th class="px-4 py-3 font-medium">Користувач</th>
                    <th class="px-4 py-3 font-medium">Email</th>
                    <th class="px-4 py-3 font-medium">Дата подання</th>
                    <th class="px-4 py-3 font-medium">Статус</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($applications as $index => $application)
                    <tr>
                        <td class="px-4 py-3">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 font-medium">{{ $application->user->name }}</td>
                        <td class="px-4 py-3">{{ $application->user->email }}</td>
                        <td class="px-4 py-3">{{ $application->created_at->format('d.m.Y H:i') }}</td>
                        <td class="px-4 py-3"><span class="badge {{ $application->isActive() ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $application->statusLabel() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">На цей тренінг ще немає заявок.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
