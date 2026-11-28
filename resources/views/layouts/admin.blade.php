@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-6 md:flex-row">
        <aside class="md:w-56 md:shrink-0">
            <div class="card p-3">
                <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Адміністрування</p>
                <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-100 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 font-semibold text-indigo-700' : '' }}">Огляд</a>
                <a href="{{ route('admin.items.index') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-100 {{ request()->routeIs('admin.items.*') ? 'bg-indigo-50 font-semibold text-indigo-700' : '' }}">Тренінги</a>
                <a href="{{ route('admin.items.create') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-100">Створити тренінг</a>
                <a href="{{ route('admin.stats') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-100 {{ request()->routeIs('admin.stats') ? 'bg-indigo-50 font-semibold text-indigo-700' : '' }}">Статистика</a>
            </div>
        </aside>
        <section class="min-w-0 flex-1">
            @yield('admin')
        </section>
    </div>
@endsection
