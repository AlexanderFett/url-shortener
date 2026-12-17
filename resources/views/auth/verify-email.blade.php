@extends('layouts.guest')

@section('title', 'Подтверждение email — ' . config('app.name'))

@section('content')
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-8 text-center">
        <h1 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">Подтвердите email</h1>
        <p class="text-gray-500 dark:text-gray-400 mb-6">
            Спасибо за регистрацию! Перед продолжением подтвердите свой адрес электронной почты, перейдя по ссылке, которую мы вам отправили.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-6 p-3 bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-xl text-sm">
                Новая ссылка для подтверждения была отправлена на ваш email.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-xl transition">
                Отправить письмо ещё раз
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="text-sm text-gray-500 dark:text-gray-400 hover:underline">
                Выйти
            </button>
        </form>
    </div>
@endsection
