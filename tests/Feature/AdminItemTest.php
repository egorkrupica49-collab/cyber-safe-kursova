<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminItemTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Новий тренінг з безпеки',
            'description' => 'Детальний опис тренінгу з безпеки в Інтернеті для слухачів.',
            'category_id' => Category::factory()->create()->id,
            'starts_at' => now()->addDays(5)->format('Y-m-d H:i'),
            'ends_at' => now()->addDays(5)->addHours(2)->format('Y-m-d H:i'),
            'capacity' => 15,
            'status' => Item::STATUS_DRAFT,
        ], $overrides);
    }

    public function test_regular_user_cannot_open_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/items')->assertForbidden();
        $this->actingAs($user)->post('/admin/items', $this->validData())->assertForbidden();
    }

    public function test_guest_is_redirected_from_admin_panel(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_can_open_admin_pages(): void
    {
        $admin = $this->admin();
        $item = Item::factory()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/items')->assertOk()->assertSee($item->title);
        $this->actingAs($admin)->get('/admin/items/create')->assertOk();
        $this->actingAs($admin)->get('/admin/items/'.$item->id)->assertOk();
        $this->actingAs($admin)->get('/admin/items/'.$item->id.'/edit')->assertOk();
        $this->actingAs($admin)->get('/admin/items/'.$item->id.'/applications')->assertOk();
        $this->actingAs($admin)->get('/admin/stats')->assertOk();
    }

    public function test_admin_can_create_item_with_image(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/items', $this->validData(['image' => UploadedFile::fake()->image('cover.png', 800, 400)]))
            ->assertRedirect('/admin/items');

        $item = Item::first();
        $this->assertSame('Новий тренінг з безпеки', $item->title);
        $this->assertSame($admin->id, $item->created_by);
        Storage::disk('public')->assertExists($item->image_path);
    }

    public function test_item_validation_errors(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/items', [
                'title' => 'abc',
                'description' => 'короткий',
                'category_id' => 999,
                'starts_at' => now()->subDay()->format('Y-m-d H:i'),
                'ends_at' => now()->subDays(2)->format('Y-m-d H:i'),
                'capacity' => 0,
                'status' => 'unknown',
            ])
            ->assertSessionHasErrors(['title', 'description', 'category_id', 'starts_at', 'ends_at', 'capacity', 'status']);

        $this->assertSame(0, Item::count());
    }

    public function test_image_type_and_size_are_validated(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post('/admin/items', $this->validData(['image' => UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf')]))
            ->assertSessionHasErrors('image');

        $this->actingAs($this->admin())
            ->post('/admin/items', $this->validData(['image' => UploadedFile::fake()->image('big.jpg')->size(3000)]))
            ->assertSessionHasErrors('image');
    }

    public function test_admin_can_update_item(): void
    {
        $item = Item::factory()->create();

        $this->actingAs($this->admin())
            ->put('/admin/items/'.$item->id, $this->validData([
                'title' => 'Оновлена назва тренінгу',
                'category_id' => $item->category_id,
                'starts_at' => $item->starts_at->format('Y-m-d H:i'),
                'ends_at' => $item->ends_at->format('Y-m-d H:i'),
                'status' => Item::STATUS_PUBLISHED,
            ]))
            ->assertRedirect('/admin/items');

        $this->assertSame('Оновлена назва тренінгу', $item->fresh()->title);
    }

    public function test_past_item_can_be_saved_with_unchanged_dates(): void
    {
        $item = Item::factory()->past()->create();

        $this->actingAs($this->admin())
            ->put('/admin/items/'.$item->id, $this->validData([
                'category_id' => $item->category_id,
                'starts_at' => $item->starts_at->format('Y-m-d H:i'),
                'ends_at' => $item->ends_at->format('Y-m-d H:i'),
            ]))
            ->assertSessionHasNoErrors();
    }

    public function test_capacity_cannot_be_less_than_active_applications(): void
    {
        $item = Item::factory()->create(['capacity' => 5]);
        Application::factory()->count(3)->for($item)->create();

        $this->actingAs($this->admin())
            ->put('/admin/items/'.$item->id, $this->validData([
                'category_id' => $item->category_id,
                'starts_at' => $item->starts_at->format('Y-m-d H:i'),
                'ends_at' => $item->ends_at->format('Y-m-d H:i'),
                'capacity' => 2,
            ]))
            ->assertSessionHasErrors('capacity');
    }

    public function test_item_without_applications_is_deleted(): void
    {
        $item = Item::factory()->create();

        $this->actingAs($this->admin())->delete('/admin/items/'.$item->id)->assertRedirect('/admin/items');

        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }

    public function test_item_with_applications_is_archived_instead_of_deleted(): void
    {
        $item = Item::factory()->create();
        Application::factory()->for($item)->create();

        $this->actingAs($this->admin())->delete('/admin/items/'.$item->id);

        $this->assertDatabaseHas('items', ['id' => $item->id, 'status' => Item::STATUS_ARCHIVED]);
    }

    public function test_admin_can_publish_item(): void
    {
        $item = Item::factory()->draft()->create(['title' => 'Тренінг до публікації']);

        $this->get('/items')->assertDontSee('Тренінг до публікації');

        $this->actingAs($this->admin())
            ->patch('/admin/items/'.$item->id.'/status', ['status' => Item::STATUS_PUBLISHED]);

        $this->get('/items')->assertSee('Тренінг до публікації');
    }

    public function test_statistics_match_database(): void
    {
        $items = Item::factory()->count(3)->create();
        Item::factory()->draft()->create();
        Application::factory()->count(4)->for($items[0])->create();
        Application::factory()->for($items[1])->create(['status' => Application::STATUS_CANCELLED]);

        $response = $this->actingAs($this->admin())->get('/admin/stats');

        $stats = $response->viewData('stats');
        $this->assertSame(4, $stats['items']);
        $this->assertSame(3, $stats['published']);
        $this->assertSame(4, $stats['active']);
        $this->assertSame(1, $stats['cancelled']);
        $this->assertSame($items[0]->id, $response->viewData('top')->first()->id);
    }
}
