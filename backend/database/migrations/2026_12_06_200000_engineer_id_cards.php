<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('engineers', function (Blueprint $t) {
            $t->string('id_card_front')->nullable()->after('about');
            $t->string('id_card_back')->nullable()->after('id_card_front');
        });
    }

    public function down(): void
    {
        Schema::table('engineers', fn (Blueprint $t) => $t->dropColumn(['id_card_front', 'id_card_back']));
    }
};
