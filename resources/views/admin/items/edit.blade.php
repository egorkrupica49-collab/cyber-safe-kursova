@extends('layouts.admin')

@section('title', 'Редагування тренінгу')

@section('admin')
    <h1 class="text-2xl font-bold">Редагування тренінгу</h1>
    <p class="mt-1 text-sm text-slate-500">Активних заявок: {{ $item->activeCount() }}. Кількість місць не може бути меншою.</p>
    <form method="POST" action="{{ route('admin.items.update', $item) }}" enctype="multipart/form-data" class="card mt-6 p-6" novalidate>
        @method('PUT')
        @include('admin.items._form', ['submit' => 'Зберегти зміни'])
    </form>
@endsection
