<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ config('app.name') }} — URL Shortener</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100 min-h-screen flex flex-col">


    <header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <div class="max-w-3xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-9 h-9 bg-blue-600 text-white rounded-lg flex items-center justify-center font-bold text-sm">
                    AL
                </div>
                <span class="text-xl font-bold tracking-tight">{{ config('app.name') }}</span>
            </a>

            <div class="flex items-center gap-6">
                <button onclick="toggleTheme()" class="text-sm text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white">
                    Сменить тему
                </button>

                @auth
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-gray-600 dark:text-gray-300 max-w-[140px] truncate" title="{{ auth()->user()->name }}">
                            {{ auth()->user()->name }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-red-600 hover:text-red-500 font-medium">
                                Выйти
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-600 dark:text-gray-300 hover:underline">Войти</a>
                    <a href="{{ route('register') }}"
                       class="text-sm bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        Регистрация
                    </a>
                @endauth
            </div>
        </div>
    </header>


    <main class="flex-1">
        <div class="max-w-3xl mx-auto px-4 py-10">

            @if (session('short_url'))
                <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-300 rounded-xl">
                    <div class="font-medium mb-1">Ссылка успешно создана!</div>
                    <a href="{{ session('short_url') }}" target="_blank" class="underline break-all">
                        {{ session('short_url') }}
                    </a>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-300 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @auth
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-8">
                    <form action="{{ route('links.store') }}" method="POST">
                        @csrf

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Длинная ссылка</label>
                                <input type="url" name="original_url" value="{{ old('original_url') }}"
                                       placeholder="https://example.com/" required
                                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-3 focus:border-blue-500 focus:ring-blue-500">
                                @error('original_url')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Свой короткий код <span class="text-gray-400 font-normal">(необязательно)</span>
                                </label>
                                <div class="flex">
                                    <span class="inline-flex items-center px-4 rounded-l-xl border border-r-0 border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-500 text-sm">
                                        {{ url('/') }}/
                                    </span>
                                    <input type="text" name="custom_code" value="{{ old('custom_code') }}"
                                           placeholder="myFictionalCode"
                                           class="flex-1 rounded-r-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-3 focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                @error('custom_code')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-xl transition">
                                Сократить
                            </button>
                        </div>
                    </form>
                </div>

                @if(isset($links) && $links->count() > 0)
                    <div class="space-y-4">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Ваши ссылки</h2>

                        @foreach($links as $link)
                            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                                <div class="flex justify-between items-start gap-4">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-3 mb-1">
                                            <a href="{{ url($link->short_code) }}" target="_blank"
                                               class="text-lg font-medium text-blue-600 hover:underline break-all">
                                                {{ url($link->short_code) }}
                                            </a>
                                            <button type="button"
                                                    onclick="navigator.clipboard.writeText('{{ url($link->short_code) }}')"
                                                    class="text-xs text-gray-500 hover:text-blue-600 dark:text-gray-400">
                                                Копировать
                                            </button>
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                            {{ $link->original_url }}
                                        </div>
                                        <div class="text-xs text-gray-400 dark:text-gray-500 mt-2">
                                            Переходов: {{ $link->clicks }}
                                        </div>
                                    </div>

                                    <form action="{{ route('links.destroy', $link) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Удалить эту ссылку?')"
                                                class="text-sm text-red-500 hover:text-red-400">
                                            Удалить
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-14 text-gray-500 dark:text-gray-400">
                        У вас пока что нет сокращённых ссылок
                    </div>
                @endif

            @else
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-12 text-center">
                    <h2 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">Сокращайте ссылки</h2>
                    <p class="text-gray-500 dark:text-gray-400 mb-8">быстро, удобно, бесплатно</p>
                    <div class="flex justify-center gap-4">
                        <a href="{{ route('login') }}"
                           class="px-6 py-3 rounded-xl border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            Войти
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-6 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition">
                            Создать аккаунт
                        </a>
                    </div>
                </div>
            @endauth
        </div>
    </main>


    <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 mt-auto">
        <div class="max-w-3xl mx-auto px-4 py-6 flex justify-between items-center text-sm text-gray-500 dark:text-gray-400">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 bg-blue-600 text-white rounded flex items-center justify-center text-xs font-bold">AL</div>
                <span>{{ config('app.name') }}</span>
            </div>
            <div>© {{ date('Y') }} {{ config('app.name') }}</div>
        </div>
    </footer>


    </body>
</html>
