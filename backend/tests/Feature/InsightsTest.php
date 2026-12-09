<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InsightsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_tracks_packages_referrals_and_exports(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'secret123']);
        $admin->forceFill(['is_admin' => true])->save();
        $user = User::create(['name' => 'Ali', 'email' => 'ali@example.test', 'password' => 'secret123']);
        $friend = User::create(['name' => 'Sara', 'email' => 'sara@example.test', 'password' => 'secret123']);
        $friend->forceFill(['referred_by_id' => $user->id])->save();
        $package = Package::create(['name' => 'Gold', 'price' => 'PKR 30,000 / year']);

        $this->actingAs($admin)->postJson("/api/admin/users/$user->id/package", ['package_id' => $package->id, 'months' => 3])
            ->assertCreated()->assertJsonPath('package_name', 'Gold')->assertJsonPath('ends_on', today()->addMonths(3)->subDay()->toDateString());
        $renewal = $this->actingAs($admin)->postJson("/api/admin/users/$user->id/package", ['package_id' => $package->id, 'months' => 1]);
        $renewal->assertJsonPath('starts_on', today()->addMonths(3)->toDateString());
        $this->actingAs($admin)->getJson('/api/admin/user-packages?status=active')->assertJsonCount(2);
        $this->actingAs($user->fresh())->getJson('/api/me')->assertJsonPath('current_package.package_name', 'Gold');

        $this->actingAs($admin)->getJson('/api/admin/referrals')->assertJsonPath('0.referrals_count', 1)->assertJsonPath('0.referrals.0.name', 'Sara');
        $this->actingAs($user->fresh())->getJson('/api/me/referrals')->assertJsonPath('0.name', 'Sara');

        $url = $this->actingAs($admin)->postJson('/api/admin/export/referrals')->json('url');
        $this->app['auth']->forgetGuards();
        $csv = $this->get($url)->assertOk()->streamedContent();
        $this->assertStringContainsString('sara@example.test', $csv);
        $this->get('/api/export/users')->assertForbidden();
        $this->actingAs($user->fresh())->postJson('/api/admin/export/users')->assertForbidden();
    }
}
