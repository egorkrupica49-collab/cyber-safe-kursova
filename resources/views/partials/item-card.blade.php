<article class="card flex flex-col overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md">
    @if ($item->imageUrl())
        <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="h-40 w-full object-cover">
    @else
        <div class="flex h-40 items-center justify-center bg-gradient-to-br from-indigo-500 via-violet-500 to-sky-500 text-5xl text-white">
            {{ ['threats' => '⚠', 'passwords' => '🔑', 'accounts' => '🔒'][$item->category->slug] ?? '🛡' }}
        </div>
    @endif
    <div class="flex flex-1 flex-col p-5">
        <span class="badge w-fit bg-indigo-50 text-indigo-700">{{ $item->category->name }}</span>
        <h3 class="mt-3 text-lg font-semibold leading-snug">{{ $item->title }}</h3>
        <p class="mt-2 flex-1 text-sm text-slate-600">{{ $item->shortDescription() }}</p>
        <dl class="mt-4 grid grid-cols-2 gap-2 text-sm">
            <div>
                <dt class="text-slate-400">Початок</dt>
                <dd class="font-medium">{{ $item->starts_at->format('d.m.Y H:i') }}</dd>
            </div>
            <div>
                <dt class="text-slate-400">Вільних місць</dt>
                <dd class="font-medium {{ $item->availableSeats() === 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                    {{ $item->availableSeats() }} / {{ $item->capacity }}
                </dd>
            </div>
        </dl>
        <a href="{{ route('items.show', $item) }}" class="btn btn-primary mt-4">Детальніше</a>
    </div>
</article>
