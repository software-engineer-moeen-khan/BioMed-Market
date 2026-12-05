<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ads', function (Blueprint $t) {
            $t->decimal('price', 12, 2)->nullable()->change();
            $t->boolean('call_for_price')->default(false)->after('price');
        });

        DB::table('users')->whereNull('referral_code')->orderBy('id')->pluck('id')
            ->each(fn ($id) => DB::table('users')->where('id', $id)->update(['referral_code' => User::newReferralCode()]));

        DB::table('settings')->where('key', 'max_ad_images')->update(['value' => '5']);
    }

    public function down(): void
    {
        DB::table('ads')->whereNull('price')->update(['price' => 0]);
        Schema::table('ads', function (Blueprint $t) {
            $t->dropColumn('call_for_price');
            $t->decimal('price', 12, 2)->nullable(false)->change();
        });
    }
};
