<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone', 30)->nullable()->after('email');
            $t->boolean('is_admin')->default(false);
            $t->timestamp('banned_at')->nullable();
            $t->string('ban_reason')->nullable();
        });

        Schema::create('departments', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100)->unique();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('stores', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('name', 150);
            $t->string('owner_name', 150);
            $t->text('description')->nullable();
            $t->string('city', 100);
            $t->string('address');
            $t->string('whatsapp', 30);
            $t->string('email', 150)->nullable();
            $t->string('logo')->nullable();
            $t->string('id_card_front');
            $t->string('id_card_back');
            $t->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index();
            $t->string('rejection_reason')->nullable();
            $t->boolean('is_verified')->default(false);
            $t->timestamps();
        });

        Schema::create('ads', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('store_id')->constrained()->cascadeOnDelete();
            $t->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title', 200);
            $t->text('description')->nullable();
            $t->string('make', 100)->nullable();
            $t->string('model', 100)->nullable();
            $t->date('manufactured_on')->nullable();
            $t->enum('condition', ['new', 'used', 'refurbished']);
            $t->unsignedInteger('quantity')->default(1);
            $t->decimal('price', 12, 2);
            $t->enum('status', ['draft', 'review', 'published', 'rejected', 'archived', 'banned'])->default('draft')->index();
            $t->string('rejection_reason')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });

        Schema::create('ad_images', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ad_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->unsignedSmallInteger('sort_order')->default(0);
        });

        Schema::create('ad_properties', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ad_id')->constrained()->cascadeOnDelete();
            $t->string('label', 100);
            $t->string('value');
        });

        Schema::create('ad_sections', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ad_id')->constrained()->cascadeOnDelete();
            $t->string('title', 150);
            $t->text('body');
        });

        Schema::create('favorites', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('ad_id')->constrained()->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['user_id', 'ad_id']);
        });

        Schema::create('ad_reports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ad_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->enum('reason', ['not_medical', 'spam', 'scam', 'inappropriate', 'other']);
            $t->text('description')->nullable();
            $t->enum('status', ['open', 'resolved'])->default('open')->index();
            $t->timestamps();
        });

        Schema::create('notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('ad_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title', 150);
            $t->string('body', 500)->nullable();
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['notifications', 'ad_reports', 'favorites', 'ad_sections', 'ad_properties', 'ad_images', 'ads', 'stores', 'departments'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['phone', 'is_admin', 'banned_at', 'ban_reason']));
    }
};
