<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('headlines', fn (Blueprint $t) => $t->unsignedSmallInteger('sort_order')->default(0));
        DB::table('headlines')->update(['sort_order' => DB::raw('id')]);
    }

    public function down(): void
    {
        Schema::table('headlines', fn (Blueprint $t) => $t->dropColumn('sort_order'));
    }
};
