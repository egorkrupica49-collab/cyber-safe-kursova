@extends('layouts.app')

@section('title', 'Реєстрація')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="card p-8">
            <h1 class="text-2xl font-bold">Створення облікового запису</h1>
            <p class="mt-1 text-sm text-slate-500">Уже зареєстровані? <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Увійдіть</a></p>

            <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4" novalidate>
                @csrf
                <div>
                    <label for="name" class="label">Ім’я</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="field" required autofocus>
                    @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="label">Електронна адреса</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="field" required>
                    @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="label">Пароль</label>
                        <button type="button" class="text-xs text-indigo-600" data-toggle-password>Показати</button>
                    </div>
                    <input type="password" id="password" name="password" class="field" data-password-meter required>
                    <div class="mt-2 h-2 w-full rounded-full bg-slate-200">
                        <div class="h-2 rounded-full transition-all" style="width: 0" data-strength-bar></div>
                    </div>
                    <p class="mt-1 text-xs text-slate-500" data-strength-label></p>
                    <p class="text-xs text-slate-400">Щонайменше 8 символів, літери та цифри.</p>
                    @error('password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="label">Підтвердження пароля</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="field" required>
                </div>
                <button type="submit" class="btn btn-primary w-full">Зареєструватися</button>
            </form>
        </div>
    </div>
@endsection
