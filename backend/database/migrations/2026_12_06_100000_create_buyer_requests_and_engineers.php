<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buyer_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title', 150);
            $t->string('condition', 20)->nullable();
            $t->unsignedInteger('quantity')->nullable();
            $t->string('budget', 60)->nullable();
            $t->string('city', 100);
            $t->string('buyer_type', 30);
            $t->string('whatsapp', 30);
            $t->text('details')->nullable();
            $t->enum('status', ['open', 'closed'])->default('open')->index();
            $t->timestamps();
        });
        Schema::create('engineers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('name', 150);
            $t->string('speciality', 100);
            $t->string('services', 255)->nullable();
            $t->string('city', 100)->index();
            $t->unsignedTinyInteger('experience_years')->default(0);
            $t->string('whatsapp', 30);
            $t->string('phone', 30)->nullable();
            $t->text('about')->nullable();
            $t->boolean('emergency')->default(false);
            $t->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index();
            $t->string('rejection_reason')->nullable();
            $t->boolean('is_verified')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('engineers');
        Schema::dropIfExists('buyer_requests');
    }
};
