<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Admin turns the share button on for each ad and store separately.
    public function up(): void
    {
        Schema::table('ads', fn (Blueprint $t) => $t->boolean('can_share')->default(false));
        Schema::table('stores', fn (Blueprint $t) => $t->boolean('can_share')->default(false));
    }

    public function down(): void
    {
        Schema::table('ads', fn (Blueprint $t) => $t->dropColumn('can_share'));
        Schema::table('stores', fn (Blueprint $t) => $t->dropColumn('can_share'));
    }
};
