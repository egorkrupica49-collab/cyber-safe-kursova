<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = $this->makeUser('Адміністратор', 'admin@cyber.test', User::ROLE_ADMIN);

        $users = collect([
            ['Олена Коваль', 'olena@cyber.test'],
            ['Андрій Шевчук', 'andrii@cyber.test'],
            ['Ірина Бондар', 'iryna@cyber.test'],
            ['Максим Ткаченко', 'maksym@cyber.test'],
        ])->map(fn ($u) => $this->makeUser($u[0], $u[1], User::ROLE_USER));

        $categories = collect([
            ['Основні загрози', 'threats'],
            ['Безпечні паролі', 'passwords'],
            ['Захист облікових записів', 'accounts'],
        ])->mapWithKeys(fn ($c) => [$c[1] => Category::create(['name' => $c[0], 'slug' => $c[1]])]);

        $data = [
            ['threats', 'Фішинг: як розпізнати підроблений лист', 'published', 3, 25],
            ['threats', 'Шкідливе програмне забезпечення та віруси-шифрувальники', 'published', 5, 20],
            ['threats', 'Соціальна інженерія в месенджерах', 'published', 8, 15],
            ['threats', 'Небезпечні публічні Wi-Fi мережі', 'published', 12, 30],
            ['threats', 'Шахрайство з онлайн-оплатою та фейкові магазини', 'published', 18, 20],
            ['passwords', 'Як створити надійний пароль', 'published', 4, 25],
            ['passwords', 'Менеджери паролів: огляд і налаштування', 'published', 9, 3],
            ['passwords', 'Парольні фрази замість складних паролів', 'published', 14, 20],
            ['passwords', 'Перевірка паролів на витоки даних', 'published', 21, 15],
            ['accounts', 'Двофакторна автентифікація для початківців', 'published', 6, 25],
            ['accounts', 'Захист акаунтів у соціальних мережах', 'published', 11, 20],
            ['accounts', 'Відновлення зламаного облікового запису', 'published', 16, 15],
            ['accounts', 'Безпека електронної пошти та резервні коди', 'published', 25, 20],
            ['threats', 'Кібербезпека для батьків і дітей', 'draft', 30, 20],
            ['accounts', 'Апаратні ключі безпеки FIDO2', 'draft', 35, 10],
            ['passwords', 'Основи цифрової гігієни (минулий тренінг)', 'archived', -10, 20],
        ];

        $items = collect($data)->map(function ($row) use ($admin, $categories) {
            [$slug, $title, $status, $days, $capacity] = $row;
            $start = now()->addDays($days)->setTime(10 + ($days % 6), 0);

            $item = new Item([
                'category_id' => $categories[$slug]->id,
                'title' => $title,
                'description' => $this->description($title, $categories[$slug]->name),
                'starts_at' => $start,
                'ends_at' => (clone $start)->addHours(2),
                'capacity' => $capacity,
                'status' => $status,
            ]);
            $item->created_by = $admin->id;
            $item->save();

            return $item;
        });

        $plan = [
            [0, 0, 'active'], [1, 0, 'active'], [2, 0, 'cancelled'],
            [0, 1, 'active'], [3, 1, 'active'],
            [0, 6, 'active'], [1, 6, 'active'], [2, 6, 'active'],
            [1, 5, 'active'], [2, 9, 'active'], [3, 9, 'active'],
            [0, 10, 'cancelled'], [1, 12, 'active'], [3, 3, 'active'],
            [0, 15, 'active'],
        ];

        foreach ($plan as [$userIndex, $itemIndex, $status]) {
            Application::create([
                'user_id' => $users[$userIndex]->id,
                'item_id' => $items[$itemIndex]->id,
                'status' => $status,
            ]);
        }
    }

    private function makeUser(string $name, string $email, string $role): User
    {
        $user = new User([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('password'),
        ]);
        $user->role = $role;
        $user->save();

        return $user;
    }

    private function description(string $title, string $category): string
    {
        return "Практичне заняття «{$title}» з розділу «{$category}». "
            .'Під час тренінгу слухачі розглянуть реальні приклади кіберінцидентів, '
            .'навчаться помічати ознаки небезпеки та отримають покрокові інструкції '
            .'щодо захисту особистих даних, пристроїв і облікових записів. '
            .'Наприкінці заняття передбачено практичне завдання та відповіді на запитання.';
    }
}
