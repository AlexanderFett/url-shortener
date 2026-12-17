@extends('layouts.guest')

@section('title', 'Вход — ' . config('app.name'))

@section('content')
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
        <h1 class="text-2xl font-bold mb-6 text-center text-gray-900 dark:text-white">Вход в аккаунт</h1>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-3 focus:border-blue-500 focus:ring-blue-500">
                @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Пароль</label>
                <input type="password" name="password" required
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-3 focus:border-blue-500 focus:ring-blue-500">
                @error('password')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 dark:border-gray-600">
                    Запомнить меня
                </label>

{{--                @if (Route::has('password.request'))--}}
{{--                    <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">--}}
{{--                        Забыли пароль?--}}
{{--                    </a>--}}
{{--                @endif--}}
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-xl transition">
                Войти
            </button>
            
        </form>

        <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
            У вас ещё нет аккаунта?
            <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Зарегистрируйтесь!</a>
        </p>
    </div>
@endsection
