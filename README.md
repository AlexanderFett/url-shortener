# ALCHE - URL Shortener

Сервис для сокращения ссылок на Laravel.

## Что умеет

- Регистрация и вход
- Создание коротких ссылок
- Свой короткий код (по желанию)
- Подсчёт переходов
- Удаление ссылок
- Тёмная тема

## Стек

- PHP
- Laravel
- Blade
- Tailwind CSS
- SQLite

## Установка

```bash
git clone https://github.com/AlexanderFett/url-shortener.git
cd url-shortener
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
php artisan serve