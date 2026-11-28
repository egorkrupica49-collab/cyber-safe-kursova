@extends('layouts.admin')

@section('title', 'Тренінги')

@section('admin')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Тренінги</h1>
        <a href="{{ route('admin.items.create') }}" class="btn btn-primary">+ Створити тренінг</a>
    </div>

    <div class="card mt-6 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-medium">Назва</th>
                    <th class="px-4 py-3 font-medium">Категорія</th>
                    <th class="px-4 py-3 font-medium">Початок</th>
                    <th class="px-4 py-3 font-medium">Заявки</th>
                    <th class="px-4 py-3 font-medium">Статус</th>
                    <th class="px-4 py-3 font-medium text-right">Дії</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($items as $item)
                    <tr class="align-top">
                        <td class="px-4 py-3 font-medium"><a href="{{ route('admin.items.show', $item) }}" class="hover:text-indigo-600">{{ $item->title }}</a></td>
                        <td class="px-4 py-3">{{ $item->category->name }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $item->starts_at->format('d.m.Y H:i') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('admin.items.applications', $item) }}" class="text-indigo-600 hover:underline">{{ $item->active_applications_count }} / {{ $item->capacity }}</a>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.items.status', $item) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="rounded-md border border-slate-300 px-2 py-1 text-xs" onchange="this.form.submit()">
                                    @foreach (\App\Models\Item::STATUSES as $value => $label)
                                        <option value="{{ $value }}" @selected($item->status === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-3 whitespace-nowrap">
                                <a href="{{ route('admin.items.show', $item) }}" class="text-slate-600 hover:underline">Перегляд</a>
                                <a href="{{ route('admin.items.edit', $item) }}" class="text-indigo-600 hover:underline">Редагувати</a>
                                <form method="POST" action="{{ route('admin.items.destroy', $item) }}" data-confirm="{{ $item->applications_count ? 'Тренінг має заявки і буде переведений в архів. Продовжити?' : 'Видалити тренінг остаточно?' }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">{{ $item->applications_count ? 'В архів' : 'Видалити' }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Тренінгів ще немає.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $items->links() }}</div>
@endsection
