<!DOCTYPE html>
<html lang="ru" class="h-full">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', config('app.name'))</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100 min-h-screen antialiased">

    <div class="min-h-screen flex flex-col">

        <header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
            <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="w-9 h-9 bg-blue-600 text-white rounded-lg flex items-center justify-center font-bold text-sm">
                        AL
                    </div>
                    <span class="text-xl font-bold tracking-tight">{{ config('app.name') }}</span>
                </a>

                <button onclick="toggleTheme()"
                        class="text-sm text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white transition">
                    Сменить тему
                </button>
            </div>
        </header>

        <main class="flex-1 flex items-center justify-center px-4 py-12">
            <div class="w-full max-w-md">
                @yield('content')
            </div>
        </main>

        <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
            <div class="max-w-5xl mx-auto px-4 py-5 flex justify-between items-center text-sm text-gray-500 dark:text-gray-400">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 bg-blue-600 text-white rounded flex items-center justify-center text-xs font-bold">AL</div>
                    <span>{{ config('app.name') }}</span>
                </div>
                <span>© {{ date('Y') }} {{ config('app.name') }}</span>
            </div>
        </footer>

    </div>

    </body>
</html>
