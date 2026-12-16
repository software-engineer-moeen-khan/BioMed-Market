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

    public function test_complaints_dates_reminders_reorder_and_export_all(): void
    {
        $user = User::create(['name' => 'Ali', 'email' => 'ali@example.test', 'password' => 'secret123']);
        $admin = User::create(['name' => 'Admin', 'email' => 'boss@example.test', 'password' => 'secret123']);
        $admin->forceFill(['is_admin' => true])->save();
        $package = Package::create(['name' => 'Gold', 'price' => 'PKR 1']);
        $faq = \App\Models\Faq::create(['question' => 'A?', 'answer' => 'a']);
        $faq2 = \App\Models\Faq::create(['question' => 'B?', 'answer' => 'b']);

        $id = $this->actingAs($user)->postJson('/api/complaints', ['type' => 'appeal', 'subject' => 'Ad rejected', 'message' => 'Please check'])->assertCreated()->json('id');
        $this->actingAs($admin)->getJson('/api/admin/complaints?type=appeal')->assertJsonPath('0.user.name', 'Ali');
        $this->actingAs($admin)->postJson("/api/admin/complaints/$id/reply", ['reply' => 'Fixed'])->assertJsonPath('status', 'resolved');
        $this->actingAs($user)->getJson('/api/me/complaints')->assertJsonPath('0.admin_reply', 'Fixed');

        $this->actingAs($admin)->postJson("/api/admin/users/$user->id/package", ['package_id' => $package->id, 'starts_on' => today()->subMonth()->toDateString(), 'ends_on' => today()->subDay()->toDateString()])
            ->assertJsonPath('ends_on', today()->subDay()->toDateString());
        $this->actingAs($admin)->getJson('/api/admin/stats')->assertJsonPath('open_complaints', 0);
        $this->assertDatabaseHas('notifications', ['user_id' => $admin->id, 'title' => 'Package expired']);
        $this->actingAs($admin)->getJson('/api/admin/stats');
        $this->assertSame(1, \App\Models\Notification::where('user_id', $admin->id)->count());

        $this->actingAs($admin)->postJson('/api/admin/reorder/faqs', ['ids' => [$faq2->id, $faq->id]])->assertOk();
        $this->getJson('/api/faqs')->assertJsonPath('0.question', 'B?');

        $pay = $this->actingAs($user)->postJson("/api/packages/$package->id/pay", ['transaction_id' => 'TX123'])->assertCreated()->json('id');
        $this->actingAs($admin)->getJson('/api/admin/package-payments?status=pending')->assertJsonPath('0.transaction_id', 'TX123')->assertJsonPath('0.user.name', 'Ali');
        $this->actingAs($admin)->postJson("/api/admin/users/$user->id/package", ['package_id' => $package->id, 'months' => 1, 'payment_id' => $pay])->assertCreated();
        $this->assertDatabaseHas('package_payments', ['id' => $pay, 'status' => 'approved']);
        $package->update(['needs_details' => true]);
        $this->actingAs($user)->postJson("/api/packages/$package->id/pay", ['transaction_id' => 'TX5'])->assertJsonValidationErrors('details');
        $this->actingAs($user)->postJson("/api/packages/$package->id/pay", ['transaction_id' => 'TX5', 'details' => 'My clinic'])->assertJsonPath('details', 'My clinic');
        $this->actingAs($admin)->postJson("/api/admin/users/$user->id/notify", ['title' => 'Hi', 'body' => 'Hello'])->assertCreated();
        $this->assertDatabaseHas('notifications', ['user_id' => $user->id, 'title' => 'Hi']);
        $package->update(['is_subscribable' => false]);
        $this->actingAs($user)->postJson("/api/packages/$package->id/pay", ['transaction_id' => 'TX9'])->assertStatus(422);

        $qr = $this->actingAs($admin)->post('/api/admin/settings', ['payment_qr' => \Illuminate\Http\UploadedFile::fake()->image('qr.png')], ['Accept' => 'application/json'])->assertOk()->json('payment_qr');
        $this->assertStringContainsString('/storage/settings/', $qr);

        $url = $this->actingAs($admin)->postJson('/api/admin/export/all')->json('url');
        $this->get($url)->assertOk()->assertHeader('content-type', 'application/zip');
    }
}
