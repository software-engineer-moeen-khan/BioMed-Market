<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Packages that only got an early "expiring soon" reminder still get the "expired" one.
    public function up(): void
    {
        DB::table('user_packages')->where('ends_on', '>=', now()->toDateString())->update(['reminded_at' => null]);
    }

    public function down(): void
    {
    }
};
