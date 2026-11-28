<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_apply(): void
    {
        $item = Item::factory()->create();

        $this->post('/items/'.$item->id.'/apply')->assertRedirect('/login');
        $this->assertSame(0, Application::count());
    }

    public function test_user_can_apply(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create();

        $this->actingAs($user)->post('/items/'.$item->id.'/apply')->assertSessionHas('success');

        $this->assertDatabaseHas('applications', ['user_id' => $user->id, 'item_id' => $item->id, 'status' => 'active']);
    }

    public function test_duplicate_application_is_not_created(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create();

        $this->actingAs($user)->post('/items/'.$item->id.'/apply');
        $this->actingAs($user)->post('/items/'.$item->id.'/apply')->assertSessionHas('error');

        $this->assertSame(1, Application::count());
    }

    public function test_cancel_frees_seat_and_reapply_reactivates(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['capacity' => 20]);
        Application::factory()->count(15)->for($item)->create();

        $this->assertSame(5, $item->fresh()->availableSeats());

        $this->actingAs($user)->post('/items/'.$item->id.'/apply');
        $this->assertSame(4, $item->fresh()->availableSeats());

        $application = Application::where('user_id', $user->id)->first();
        $this->actingAs($user)->delete('/applications/'.$application->id)->assertSessionHas('success');
        $this->assertSame('cancelled', $application->fresh()->status);
        $this->assertSame(5, $item->fresh()->availableSeats());

        $this->actingAs($user)->post('/items/'.$item->id.'/apply');
        $this->assertSame('active', $application->fresh()->status);
        $this->assertSame(1, Application::where('user_id', $user->id)->count());
    }

    public function test_full_item_blocks_new_applications(): void
    {
        $item = Item::factory()->create(['capacity' => 2]);
        Application::factory()->count(2)->for($item)->create();
        $user = User::factory()->create();

        $this->actingAs($user)->post('/items/'.$item->id.'/apply')->assertSessionHas('error');

        $this->assertSame(2, $item->activeApplications()->count());
    }

    public function test_cannot_apply_to_archived_or_draft_item(): void
    {
        $user = User::factory()->create();
        $archived = Item::factory()->archived()->create();
        $draft = Item::factory()->draft()->create();

        $this->actingAs($user)->post('/items/'.$archived->id.'/apply')->assertSessionHas('error');
        $this->actingAs($user)->post('/items/'.$draft->id.'/apply')->assertSessionHas('error');

        $this->assertSame(0, Application::count());
    }

    public function test_cannot_apply_to_started_item(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->past()->create();

        $this->actingAs($user)->post('/items/'.$item->id.'/apply')->assertSessionHas('error');

        $this->assertSame(0, Application::count());
    }

    public function test_user_cannot_cancel_foreign_application(): void
    {
        $application = Application::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($other)->delete('/applications/'.$application->id)->assertForbidden();

        $this->assertSame('active', $application->fresh()->status);
    }

    public function test_cabinet_shows_only_own_applications(): void
    {
        $user = User::factory()->create();
        $mine = Application::factory()->for($user)->create();
        $foreign = Application::factory()->create();

        $this->actingAs($user)->get('/cabinet')
            ->assertOk()
            ->assertSee($mine->item->title)
            ->assertDontSee($foreign->item->title);
    }
}
