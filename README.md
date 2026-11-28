# КіберБезпека — WEB-застосунок «Безпека в Інтернеті»

Курсова робота, варіант 8. Платформа запису на тренінги з кібербезпеки:
адміністратор створює та публікує тренінги, відвідувачі переглядають каталог,
зареєстровані користувачі подають заявки на участь.

Розділи (категорії): **Основні загрози**, **Безпечні паролі**, **Захист облікових записів**,
окрема сторінка — **Корисні посилання**.

## Технології

PHP 8.2+, Laravel 12, Blade, Tailwind CSS 4 (через Vite), JavaScript, MySQL/MariaDB, Eloquent ORM, PHPUnit.

## Що потрібно встановити

| Програма | Де взяти |
|---|---|
| PHP 8.2+ і Composer | Laravel Herd (https://herd.laravel.com) або XAMPP + Composer |
| Node.js 18+ | https://nodejs.org (у Herd уже є) |
| MySQL або MariaDB | XAMPP (https://www.apachefriends.org), Herd Pro або окремий MySQL |

## Встановлення та запуск

1. Запустіть MySQL (наприклад, кнопка **Start** біля MySQL у XAMPP Control Panel).
2. Створіть базу даних `cyber_safe` (phpMyAdmin → «Створити БД», кодування `utf8mb4_unicode_ci`)
   або командою:
   ```
   mysql -u root -e "CREATE DATABASE cyber_safe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
   ```
3. Відкрийте PowerShell у папці проєкту та виконайте:
   ```
   powershell -ExecutionPolicy Bypass -File .\setup.ps1
   ```
   Скрипт створить `.env`, встановить залежності, виконає міграції з тестовими даними,
   створить посилання на сховище зображень і збере ресурси Tailwind.
   За потреби змініть у `.env` параметри `DB_USERNAME` / `DB_PASSWORD`.
4. Запустіть сервер:
   ```
   php artisan serve
   ```
   і відкрийте http://localhost:8000

Ручний варіант замість `setup.ps1`:

```
copy .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Повторно відтворити демонстраційні дані: `php artisan migrate:fresh --seed`.

## Демонстраційні облікові записи

| Роль | Email | Пароль |
|---|---|---|
| Адміністратор | admin@cyber.test | password |
| Користувач | olena@cyber.test | password |
| Користувач | andrii@cyber.test | password |
| Користувач | iryna@cyber.test | password |
| Користувач | maksym@cyber.test | password |

Сідер створює 3 категорії, 16 тренінгів (13 опублікованих, 2 чернетки, 1 архівний),
13 активних і 2 скасовані заявки; тренінг «Менеджери паролів: огляд і налаштування» повністю заповнений.

## Тести

```
php artisan test
```

Тести використовують SQLite у пам'яті (потрібне розширення `pdo_sqlite`, у Herd воно є).

## Основні маршрути

| Метод | URL | Призначення |
|---|---|---|
| GET | / | Головна сторінка |
| GET | /items | Каталог (пошук, фільтри, пагінація по 9) |
| GET | /items/{item} | Детальна сторінка тренінгу |
| GET | /links | Корисні посилання |
| GET/POST | /register, /login | Реєстрація та вхід |
| POST | /logout | Вихід |
| GET | /cabinet | Особистий кабінет |
| POST | /items/{item}/apply | Подання заявки |
| DELETE | /applications/{application} | Скасування заявки |
| GET | /admin | Адміністративна панель |
| GET | /admin/stats | Статистика |
| resource | /admin/items | CRUD тренінгів |
| PATCH | /admin/items/{item}/status | Зміна статусу публікації |
| GET | /admin/items/{item}/applications | Заявки на тренінг |
