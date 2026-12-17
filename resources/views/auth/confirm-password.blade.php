@extends('layouts.guest')

@section('title', 'Подтверждение пароля — ' . config('app.name'))

@section('content')
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8">
        <h1 class="text-2xl font-bold mb-2 text-center text-gray-900 dark:text-white">Подтвердите пароль</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 text-center mb-6">
            Пожалуйста, введите пароль для продолжения
        </p>

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Пароль</label>
                <input type="password" name="password" required
                       class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white px-4 py-3">
                @error('password')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-xl transition">
                Подтвердить
            </button>
        </form>
    </div>
@endsection
