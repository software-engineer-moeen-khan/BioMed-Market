<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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
        $this->actingAs($buyer)->getJson('/api/buyer-requests')->assertForbidden();
        $seller = User::create(['name' => 'Seller', 'email' => 'seller@example.test', 'password' => 'secret123']);
        $seller->store()->create(['name' => 'Shop', 'owner_name' => 'S', 'city' => 'Lahore', 'address' => 'X', 'whatsapp' => '03001234567', 'id_card_front' => 'a', 'id_card_back' => 'b', 'status' => 'approved']);
        $this->actingAs($seller)->getJson('/api/buyer-requests?q=CT')->assertJsonPath('data.0.title', 'Need CT scanner');

        $other = User::create(['name' => 'Other', 'email' => 'other@example.test', 'password' => 'secret123']);
        $this->actingAs($other)->postJson("/api/buyer-requests/$id/close")->assertForbidden();
        $this->actingAs($buyer)->postJson("/api/buyer-requests/$id/close")->assertJsonPath('status', 'closed');
        $this->actingAs($seller)->getJson('/api/buyer-requests')->assertJsonCount(0, 'data');

        $this->actingAs($buyer)->postJson("/api/buyer-requests/$id/close");
        Setting::create(['key' => 'request_days', 'value' => '2']);
        $this->travel(3)->days();
        $this->actingAs($seller)->getJson('/api/buyer-requests')->assertJsonCount(0, 'data');
        $this->assertDatabaseMissing('buyer_requests', ['id' => $id]);
    }

    public function test_engineer_shows_only_after_admin_approval(): void
    {
        Storage::fake('local');
        $user = User::create(['name' => 'Eng', 'email' => 'eng@example.test', 'password' => 'secret123']);
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'secret123']);
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($user)->postJson('/api/my-engineer', ['name' => 'Eng'])->assertJsonValidationErrors(['id_card_front', 'id_card_back', 'qualification_doc']);
        $id = $this->actingAs($user)->postJson('/api/my-engineer', [
            'id_card_front' => UploadedFile::fake()->image('front.jpg'), 'id_card_back' => UploadedFile::fake()->image('back.jpg'),
            'qualification_doc' => UploadedFile::fake()->image('degree.jpg'),
            'name' => 'Eng', 'speciality' => 'Others', 'speciality_other' => 'Dialysis machines', 'city' => 'Karachi', 'experience_years' => 5, 'whatsapp' => '03001234567', 'email' => 'eng@example.test', 'emergency' => '1',
        ])->assertCreated()->assertJsonPath('emergency', true)->json('id');
        $this->getJson('/api/engineers')->assertJsonCount(0);

        $this->actingAs($user)->postJson("/api/admin/engineers/$id/approve")->assertForbidden();
        $this->actingAs($admin)->postJson("/api/admin/engineers/$id/approve")->assertOk();
        $this->getJson('/api/engineers?city=Karachi&emergency=1&speciality=Others')->assertJsonPath('0.name', 'Eng')->assertJsonPath('0.speciality', 'Dialysis machines')->assertJsonMissingPath('0.qualification_doc')->assertJsonPath('0.email', 'eng@example.test')->assertJsonMissingPath('0.id_card_front')->assertJsonMissingPath('0.whatsapp');
        $this->actingAs($admin)->postJson("/api/admin/engineers/$id/verify")->assertOk();
        $this->getJson('/api/engineers')->assertJsonPath('0.whatsapp', '03001234567');
        $this->actingAs($admin)->get("/api/admin/engineers/$id/id-card/front")->assertOk();
        $this->actingAs($admin)->get("/api/admin/engineers/$id/id-card/qualification")->assertOk();
        $this->assertDatabaseHas('notifications', ['user_id' => $user->id]);

        $this->actingAs($user->fresh())->postJson('/api/my-engineer', [
            'name' => 'Eng', 'speciality' => 'CT & MRI', 'city' => 'Lahore', 'experience_years' => 5, 'whatsapp' => '03001234567', 'email' => 'eng@example.test', 'emergency' => '1',
        ])->assertJsonPath('status', 'pending');
        $this->getJson('/api/engineers')->assertJsonCount(0);
    }
}
