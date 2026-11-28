@extends('layouts.admin')

@section('title', 'Створення тренінгу')

@section('admin')
    <h1 class="text-2xl font-bold">Створення тренінгу</h1>
    <form method="POST" action="{{ route('admin.items.store') }}" enctype="multipart/form-data" class="card mt-6 p-6" novalidate>
        @include('admin.items._form', ['submit' => 'Створити'])
    </form>
@endsection
