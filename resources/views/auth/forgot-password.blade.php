@extends('layouts.guest')

@section('title', 'Восстановление пароля — ' . config('app.name'))

@section('content')
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
        <h1 class="text-2xl font-bold mb-2 text-center text-gray-900 dark:text-white">Забыли пароль?</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 text-center mb-6">
            Укажите email и мы отправим ссылку для сброса пароля
        </p>

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-3 focus:border-blue-500 focus:ring-blue-500">
                @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-xl transition">
                Отправить ссылку
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Вернуться к странице входа в аккаунт</a>
        </p>
    </div>
@endsection
