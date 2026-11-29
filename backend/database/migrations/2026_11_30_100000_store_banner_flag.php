<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', fn (Blueprint $table) => $table->boolean('is_banner')->default(false));
        DB::table('stores')->whereNotNull('banner')->update(['is_banner' => true]);
        Schema::table('stores', fn (Blueprint $table) => $table->dropColumn('banner'));
    }

    public function down(): void
    {
        Schema::table('stores', fn (Blueprint $table) => $table->string('banner')->nullable());
        Schema::table('stores', fn (Blueprint $table) => $table->dropColumn('is_banner'));
    }
};
