@extends('layouts.app')

@section('title', 'Корисні посилання')

@section('content')
    <h1 class="text-3xl font-bold">Корисні посилання</h1>
    <p class="mt-2 text-slate-600">Перевірені ресурси, які допоможуть дізнатися більше про безпеку в Інтернеті.</p>

    @php
        $groups = [
            'Державні та офіційні ресурси' => [
                ['CERT-UA', 'https://cert.gov.ua', 'Урядова команда реагування на комп’ютерні надзвичайні події України.'],
                ['Кіберполіція України', 'https://cyberpolice.gov.ua', 'Повідомлення про кіберзлочини та поради з безпеки.'],
                ['Дія.Цифрова освіта', 'https://osvita.diia.gov.ua', 'Безкоштовні освітні серіали з цифрової грамотності та кібергігієни.'],
            ],
            'Перевірка паролів і витоків' => [
                ['Have I Been Pwned', 'https://haveibeenpwned.com', 'Перевірка, чи потрапляла ваша адреса до відомих витоків даних.'],
                ['Bitwarden', 'https://bitwarden.com', 'Менеджер паролів з відкритим кодом.'],
                ['KeePassXC', 'https://keepassxc.org', 'Офлайн-менеджер паролів для Windows, macOS та Linux.'],
            ],
            'Захист облікових записів' => [
                ['Google: перевірка безпеки', 'https://myaccount.google.com/security-checkup', 'Аналіз налаштувань безпеки облікового запису Google.'],
                ['2FA Directory', 'https://2fa.directory', 'Перелік сервісів, що підтримують двофакторну автентифікацію.'],
                ['Microsoft: безпека облікового запису', 'https://account.microsoft.com/security', 'Керування паролем і способами входу Microsoft.'],
            ],
        ];
    @endphp

    <div class="mt-8 space-y-8">
        @foreach ($groups as $title => $links)
            <section>
                <h2 class="text-xl font-semibold">{{ $title }}</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-3">
                    @foreach ($links as [$name, $url, $text])
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="card block p-5 transition hover:border-indigo-300">
                            <p class="font-semibold text-indigo-700">{{ $name }} ↗</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $text }}</p>
                            <p class="mt-2 truncate text-xs text-slate-400">{{ $url }}</p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
@endsection
