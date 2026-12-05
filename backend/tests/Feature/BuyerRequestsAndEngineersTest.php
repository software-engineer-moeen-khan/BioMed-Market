<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuyerRequestsAndEngineersTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_request_is_listed_until_its_owner_closes_it(): void
    {
        $buyer = User::create(['name' => 'Buyer', 'email' => 'buyer@example.test', 'password' => 'secret123']);
        $this->postJson('/api/buyer-requests', ['title' => 'Need CT scanner'])->assertUnauthorized();

        $id = $this->actingAs($buyer)->postJson('/api/buyer-requests', [
            'title' => 'Need CT scanner', 'city' => 'Lahore', 'buyer_type' => 'Hospital', 'whatsapp' => '03001234567', 'budget' => 'Ask buyer',
        ])->assertCreated()->json('id');
        $this->getJson('/api/buyer-requests?q=CT')->assertJsonPath('data.0.title', 'Need CT scanner');

        $other = User::create(['name' => 'Other', 'email' => 'other@example.test', 'password' => 'secret123']);
        $this->actingAs($other)->postJson("/api/buyer-requests/$id/close")->assertForbidden();
        $this->actingAs($buyer)->postJson("/api/buyer-requests/$id/close")->assertJsonPath('status', 'closed');
        $this->getJson('/api/buyer-requests')->assertJsonCount(0, 'data');
    }

    public function test_engineer_shows_only_after_admin_approval(): void
    {
        $user = User::create(['name' => 'Eng', 'email' => 'eng@example.test', 'password' => 'secret123']);
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'secret123']);
        $admin->forceFill(['is_admin' => true])->save();

        $id = $this->actingAs($user)->postJson('/api/my-engineer', [
            'name' => 'Eng', 'speciality' => 'CT & MRI', 'city' => 'Karachi', 'experience_years' => 5, 'whatsapp' => '03001234567', 'emergency' => '1',
        ])->assertCreated()->assertJsonPath('emergency', true)->json('id');
        $this->getJson('/api/engineers')->assertJsonCount(0);

        $this->actingAs($user)->postJson("/api/admin/engineers/$id/approve")->assertForbidden();
        $this->actingAs($admin)->postJson("/api/admin/engineers/$id/approve")->assertOk();
        $this->getJson('/api/engineers?city=Karachi&emergency=1')->assertJsonPath('0.name', 'Eng');
        $this->assertDatabaseHas('notifications', ['user_id' => $user->id]);
    }
}
