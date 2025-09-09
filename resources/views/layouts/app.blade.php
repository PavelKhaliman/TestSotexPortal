<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Сотекс</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-blue-900">
    <header class="bg-white border-b border-blue-100">
        <div class="max-w-7xl mx-auto px-4">
            <nav class="h-16 flex items-center justify-between">
                <a href="/" class="flex items-center gap-3" aria-label="Сотекс">
                    <img src="{{ asset('images/sotex-logo.svg') }}" alt="Сотекс" class="h-8 w-auto select-none"/>
                </a>

                <ul class="flex items-center gap-6 text-sm">
                    <li><a href="/" class="text-blue-700 hover:text-blue-900">Главная</a></li>
                    <li><a href="{{ route('account') }}" class="text-blue-700 hover:text-blue-900">Личный кабинет</a></li>
                    <li>
                        <a href="{{ route('login') }}" class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                            Вход
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4">
        <div class="flex gap-6 py-6">
            @include('components.sidebar')

            <main class="flex-1">
                @yield('content')
            </main>
        </div>
    </div>
</body>
@yield('scripts')
</html>


