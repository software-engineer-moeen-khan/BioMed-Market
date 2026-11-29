<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ads', function (Blueprint $t) {
            $t->enum('condition', ['new', 'used', 'refurbished', 'disposables', 'pharma'])->change();
            $t->boolean('is_offer')->default(false)->index();
            $t->unsignedSmallInteger('priority')->default(0);
        });
        Schema::table('stores', function (Blueprint $t) {
            $t->enum('status', ['pending', 'approved', 'rejected', 'banned'])->default('pending')->change();
            $t->string('banner')->nullable();
            $t->unsignedInteger('ad_slots')->default(10);
            $t->boolean('hide_contact')->default(false);
        });
        Schema::table('users', function (Blueprint $t) {
            $t->string('referral_code', 30)->nullable()->unique();
            $t->foreignId('referred_by_id')->nullable()->constrained('users')->nullOnDelete();
        });
        Schema::table('departments', fn (Blueprint $t) => $t->boolean('is_archived')->default(false));

        Schema::create('packages', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('tagline', 200)->nullable();
            $t->string('price', 60);
            $t->text('features')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->timestamps();
        });
        Schema::create('faqs', function (Blueprint $t) {
            $t->id();
            $t->string('question');
            $t->text('answer');
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->timestamps();
        });
        Schema::create('headlines', function (Blueprint $t) {
            $t->id();
            $t->string('text', 200);
            $t->timestamps();
        });
        Schema::create('announcements', function (Blueprint $t) {
            $t->id();
            $t->string('title', 150);
            $t->string('body', 500);
            $t->timestamps();
        });
        Schema::create('settings', function (Blueprint $t) {
            $t->string('key', 50)->primary();
            $t->text('value')->nullable();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'announcements', 'headlines', 'faqs', 'packages'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('departments', fn (Blueprint $t) => $t->dropColumn('is_archived'));
        Schema::table('users', function (Blueprint $t) {
            $t->dropConstrainedForeignId('referred_by_id');
            $t->dropColumn('referral_code');
        });
        Schema::table('stores', fn (Blueprint $t) => $t->dropColumn(['banner', 'ad_slots', 'hide_contact']));
        Schema::table('ads', fn (Blueprint $t) => $t->dropColumn(['is_offer', 'priority']));
    }
};
