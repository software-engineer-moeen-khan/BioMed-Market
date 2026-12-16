<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $t) {
            $t->boolean('needs_details')->default(false);
            $t->string('details_prompt')->nullable();
        });
        Schema::table('package_payments', fn (Blueprint $t) => $t->text('details')->nullable());
    }

    public function down(): void
    {
        Schema::table('packages', fn (Blueprint $t) => $t->dropColumn(['needs_details', 'details_prompt']));
        Schema::table('package_payments', fn (Blueprint $t) => $t->dropColumn('details'));
    }
};
