## GOLOS — «Голос Идеала»

Telegram-сервис (бот + Mini App) для анализа речи и прогресса тренировок.

### Структура репозитория

- `backend/` — Backend на PHP (Laravel 10+) + Telegram webhook + очереди для Whisper/GPT
- `miniapp/` — Telegram Mini App (React + Vite) с личным кабинетом и аналитикой

### Backend (Laravel)

В каталоге `backend/` лежит полноценный Laravel 10 (есть `artisan`, `vendor/`, `bootstrap/`). Если зависимости ещё не ставили:

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Webhook бота (после деплоя): `POST https://ваш-домен/telegram/webhook`.

Mini App:

```bash
cd miniapp
npm i
npm run dev
```

### Переменные окружения (backend)

См. `backend/.env.example`.

