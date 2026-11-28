<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_upcoming_published_items(): void
    {
        $visible = Item::factory()->create(['title' => 'Фішинг для початківців']);
        Item::factory()->draft()->create(['title' => 'Прихована чернетка']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Фішинг для початківців')
            ->assertDontSee('Прихована чернетка');
    }

    public function test_catalog_shows_only_published_items(): void
    {
        Item::factory()->create(['title' => 'Опублікований тренінг']);
        Item::factory()->draft()->create(['title' => 'Тренінг-чернетка']);
        Item::factory()->archived()->create(['title' => 'Архівний тренінг']);

        $this->get('/items')
            ->assertOk()
            ->assertSee('Опублікований тренінг')
            ->assertDontSee('Тренінг-чернетка')
            ->assertDontSee('Архівний тренінг');
    }

    public function test_catalog_search_by_title(): void
    {
        Item::factory()->create(['title' => 'Менеджери паролів']);
        Item::factory()->create(['title' => 'Небезпечний Wi-Fi']);

        $this->get('/items?q=паролів')
            ->assertOk()
            ->assertSee('Менеджери паролів')
            ->assertDontSee('Небезпечний Wi-Fi');
    }

    public function test_catalog_filter_by_category(): void
    {
        $threats = Category::factory()->create(['slug' => 'threats']);
        $accounts = Category::factory()->create(['slug' => 'accounts']);
        Item::factory()->for($threats)->create(['title' => 'Соціальна інженерія']);
        Item::factory()->for($accounts)->create(['title' => 'Двофакторна автентифікація']);

        $this->get('/items?category=accounts')
            ->assertOk()
            ->assertSee('Двофакторна автентифікація')
            ->assertDontSee('Соціальна інженерія');
    }

    public function test_catalog_filter_by_date(): void
    {
        Item::factory()->create(['title' => 'Ранній тренінг', 'starts_at' => now()->addDays(2), 'ends_at' => now()->addDays(2)->addHour()]);
        Item::factory()->create(['title' => 'Пізній тренінг', 'starts_at' => now()->addDays(40), 'ends_at' => now()->addDays(40)->addHour()]);

        $this->get('/items?date_from='.now()->addDays(30)->toDateString())
            ->assertOk()
            ->assertSee('Пізній тренінг')
            ->assertDontSee('Ранній тренінг');
    }

    public function test_catalog_is_paginated_by_nine(): void
    {
        Item::factory()->count(10)->create();

        $response = $this->get('/items');

        $response->assertOk();
        $this->assertCount(9, $response->viewData('items'));
        $this->assertSame(10, $response->viewData('items')->total());
    }

    public function test_item_details_page_opens(): void
    {
        $item = Item::factory()->create(['capacity' => 20]);

        $this->get('/items/'.$item->id)
            ->assertOk()
            ->assertSee($item->title)
            ->assertSee('Вільних місць');
    }

    public function test_missing_item_returns_404(): void
    {
        $this->get('/items/999999')->assertNotFound();
    }

    public function test_draft_item_is_hidden_from_guests(): void
    {
        $item = Item::factory()->draft()->create();

        $this->get('/items/'.$item->id)->assertNotFound();
    }
}
