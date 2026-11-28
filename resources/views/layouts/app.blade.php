<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Головна') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-800 antialiased">
    <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/90 backdrop-blur">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-bold text-indigo-700">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-white">🛡</span>
                {{ config('app.name') }}
            </a>

            <button type="button" class="rounded-md p-2 text-slate-600 hover:bg-slate-100 md:hidden" data-menu-toggle aria-label="Меню">☰</button>

            <div class="absolute left-0 right-0 top-full hidden border-b border-slate-200 bg-white px-4 pb-4 md:static md:flex md:items-center md:gap-6 md:border-0 md:bg-transparent md:p-0" data-menu>
                <a href="{{ route('home') }}" class="block py-2 text-sm font-medium hover:text-indigo-600 {{ request()->routeIs('home') ? 'text-indigo-600' : '' }}">Головна</a>
                <a href="{{ route('items.index') }}" class="block py-2 text-sm font-medium hover:text-indigo-600 {{ request()->routeIs('items.*') ? 'text-indigo-600' : '' }}">Тренінги</a>
                <a href="{{ route('links') }}" class="block py-2 text-sm font-medium hover:text-indigo-600 {{ request()->routeIs('links') ? 'text-indigo-600' : '' }}">Корисні посилання</a>
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block py-2 text-sm font-medium hover:text-indigo-600 {{ request()->routeIs('admin.*') ? 'text-indigo-600' : '' }}">Адмінпанель</a>
                    @endif
                    <a href="{{ route('cabinet') }}" class="block py-2 text-sm font-medium hover:text-indigo-600 {{ request()->routeIs('cabinet') ? 'text-indigo-600' : '' }}">Кабінет</a>
                    <form method="POST" action="{{ route('logout') }}" class="py-2">
                        @csrf
                        <button type="submit" class="btn btn-secondary">Вийти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block py-2 text-sm font-medium hover:text-indigo-600">Вхід</a>
                    <a href="{{ route('register') }}" class="btn btn-primary mt-2 md:mt-0">Реєстрація</a>
                @endauth
            </div>
        </nav>
    </header>

    <div class="mx-auto w-full max-w-6xl px-4">
        @if (session('success'))
            <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 transition-opacity duration-500" data-flash>{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 transition-opacity duration-500" data-flash>{{ session('error') }}</div>
        @endif
    </div>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-6 text-sm text-slate-500 md:flex-row md:justify-between">
            <span>© {{ date('Y') }} {{ config('app.name') }} — навчальна платформа з безпеки в Інтернеті</span>
            <span>Курсова робота · Laravel + Tailwind CSS</span>
        </div>
    </footer>
</body>
</html>
