<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdRulesTest extends TestCase
{
    use RefreshDatabase;

    private User $seller;

    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seller = User::create(['name' => 'Seller', 'email' => 'seller@example.test', 'password' => 'secret123']);
        $this->seller->store()->create([
            'name' => 'Shop', 'owner_name' => 'Seller', 'city' => 'Lahore', 'address' => 'Mall Road',
            'whatsapp' => '03001234567', 'id_card_front' => 'a.png', 'id_card_back' => 'b.png', 'status' => 'approved',
        ]);
        $this->department = Department::create(['name' => 'Cardiology']);
    }

    private function adData(array $overrides = [], int $photos = 1): array
    {
        return $overrides + [
            'title' => 'ECG Machine',
            'department_id' => $this->department->id,
            'condition' => 'new',
            'quantity' => 2,
            'price' => 50000,
            'description' => '12 channel ECG machine.',
            'images' => array_map(fn ($i) => UploadedFile::fake()->image("p$i.jpg"), $photos ? range(1, $photos) : []),
        ];
    }

    public function test_new_users_get_a_unique_random_referral_code_they_can_see(): void
    {
        $first = $this->postJson('/api/register', ['name' => 'Ali', 'email' => 'ali@example.test', 'password' => 'secret123'])->assertOk();
        $code = $first->json('user.referral_code');
        $this->assertMatchesRegularExpression('/^BM[A-HJ-NP-Z2-9]{6}$/', $code);

        $second = $this->postJson('/api/register', ['name' => 'Sara', 'email' => 'sara@example.test', 'password' => 'secret123', 'referral_code' => " $code "])->assertOk();
        $this->assertNotSame($code, $second->json('user.referral_code'));
        $this->assertSame($first->json('user.id'), $second->json('user.referred_by_id'));

        $this->withToken($first->json('token'))->getJson('/api/me')
            ->assertJsonPath('referral_code', $code)
            ->assertJsonPath('referrals_count', 1);
    }

    public function test_call_for_price_ad_saves_without_a_price(): void
    {
        $ad = $this->actingAs($this->seller)->post('/api/ads', $this->adData(['price' => '', 'call_for_price' => '1']), ['Accept' => 'application/json'])
            ->assertOk()->assertJsonPath('call_for_price', true)->assertJsonPath('price', null);

        $this->actingAs($this->seller)->post('/api/ads/'.$ad->json('id'), $this->adData(['call_for_price' => '0', 'price' => 1200], 0), ['Accept' => 'application/json'])
            ->assertOk()->assertJsonPath('call_for_price', false)->assertJsonPath('price', 1200);
    }

    public function test_price_is_required_when_call_for_price_is_off(): void
    {
        $this->actingAs($this->seller)->post('/api/ads', $this->adData(['price' => '', 'call_for_price' => '0']), ['Accept' => 'application/json'])
            ->assertJsonValidationErrors('price');
    }

    public function test_photos_title_department_condition_quantity_and_description_are_required(): void
    {
        $this->actingAs($this->seller)->post('/api/ads', ['price' => 10], ['Accept' => 'application/json'])
            ->assertJsonValidationErrors(['title', 'department_id', 'condition', 'quantity', 'description']);

        $this->actingAs($this->seller)->post('/api/ads', $this->adData([], 0), ['Accept' => 'application/json'])
            ->assertStatus(422)->assertJsonPath('message', 'Add at least one photo.');
    }

    public function test_an_ad_holds_at_most_five_photos(): void
    {
        $this->actingAs($this->seller)->post('/api/ads', $this->adData([], 6), ['Accept' => 'application/json'])
            ->assertJsonValidationErrors('images');

        $ad = $this->actingAs($this->seller)->post('/api/ads', $this->adData([], 5), ['Accept' => 'application/json'])->assertOk();
        $this->assertCount(5, $ad->json('images'));

        $this->actingAs($this->seller)->post('/api/ads/'.$ad->json('id'), $this->adData([], 1), ['Accept' => 'application/json'])
            ->assertStatus(422)->assertJsonPath('message', 'You can add up to 5 photos per ad.');
    }

    public function test_ads_hide_while_their_store_is_under_review(): void
    {
        $id = $this->actingAs($this->seller)->post('/api/ads', $this->adData(), ['Accept' => 'application/json'])->json('id');
        \App\Models\Ad::whereKey($id)->update(['status' => 'published']);
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/ads')->assertJsonCount(1, 'data');

        $this->seller->store->update(['status' => 'pending']);
        $this->getJson('/api/ads')->assertJsonCount(0, 'data');
        $this->getJson("/api/ads/$id")->assertNotFound();

        $this->seller->store->update(['status' => 'approved']);
        $this->getJson('/api/ads')->assertJsonCount(1, 'data');
    }
}
