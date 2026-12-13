<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', fn (Blueprint $t) => $t->boolean('is_subscribable')->default(true));
        Schema::create('package_payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $t->string('package_name', 100);
            $t->string('package_price', 60)->nullable();
            $t->string('transaction_id', 100);
            $t->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_payments');
        Schema::table('packages', fn (Blueprint $t) => $t->dropColumn('is_subscribable'));
    }
};
