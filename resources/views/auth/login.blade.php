@extends('layouts.app')

@section('title', 'Вхід')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="card p-8">
            <h1 class="text-2xl font-bold">Вхід до системи</h1>
            <p class="mt-1 text-sm text-slate-500">Немає облікового запису? <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">Зареєструйтеся</a></p>

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4" novalidate>
                @csrf
                <div>
                    <label for="email" class="label">Електронна адреса</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="field" required autofocus>
                    @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="label">Пароль</label>
                        <button type="button" class="text-xs text-indigo-600" data-toggle-password>Показати</button>
                    </div>
                    <input type="password" id="password" name="password" class="field" data-password-meter required>
                    @error('password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="remember" class="rounded border-slate-300"> Запам’ятати мене
                </label>
                <button type="submit" class="btn btn-primary w-full">Увійти</button>
            </form>
        </div>
    </div>
@endsection
