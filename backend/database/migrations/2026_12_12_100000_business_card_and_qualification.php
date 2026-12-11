<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', fn (Blueprint $t) => $t->string('business_card')->nullable()->after('id_card_back'));
        Schema::table('engineers', fn (Blueprint $t) => $t->string('qualification_doc')->nullable()->after('id_card_back'));
        DB::table('engineers')->where('services', 'like', '%Maintenance (AMC)%')
            ->update(['services' => DB::raw("REPLACE(services, 'Maintenance (AMC)', 'Maintenance (PPM)')")]);
    }

    public function down(): void
    {
        Schema::table('stores', fn (Blueprint $t) => $t->dropColumn('business_card'));
        Schema::table('engineers', fn (Blueprint $t) => $t->dropColumn('qualification_doc'));
    }
};
