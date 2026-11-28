<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    protected $model = Item::class;

    public function definition(): array
    {
        $start = now()->addDays(fake()->numberBetween(3, 60))->setTime(fake()->numberBetween(9, 17), 0);

        return [
            'category_id' => Category::factory(),
            'created_by' => User::factory()->admin(),
            'title' => 'Тренінг: '.fake()->words(3, true),
            'description' => fake()->paragraphs(2, true),
            'starts_at' => $start,
            'ends_at' => (clone $start)->addHours(2),
            'capacity' => 20,
            'image_path' => null,
            'status' => Item::STATUS_PUBLISHED,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => Item::STATUS_DRAFT]);
    }

    public function archived(): static
    {
        return $this->state(fn () => ['status' => Item::STATUS_ARCHIVED]);
    }

    public function past(): static
    {
        return $this->state(fn () => [
            'starts_at' => now()->subDays(5),
            'ends_at' => now()->subDays(5)->addHours(2),
        ]);
    }
}
