<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->enum('type', ['complaint', 'appeal']);
            $t->string('subject', 150);
            $t->text('message');
            $t->enum('status', ['open', 'resolved'])->default('open')->index();
            $t->text('admin_reply')->nullable();
            $t->timestamps();
        });
        Schema::table('stores', fn (Blueprint $t) => $t->string('phone', 30)->nullable()->after('whatsapp'));
        Schema::table('user_packages', fn (Blueprint $t) => $t->timestamp('reminded_at')->nullable());
        Schema::table('hospitals', fn (Blueprint $t) => $t->unsignedSmallInteger('sort_order')->default(0));
        foreach (DB::table('hospitals')->orderBy('city')->orderBy('name')->pluck('id') as $i => $id) {
            DB::table('hospitals')->where('id', $id)->update(['sort_order' => $i + 1]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
        Schema::table('stores', fn (Blueprint $t) => $t->dropColumn('phone'));
        Schema::table('user_packages', fn (Blueprint $t) => $t->dropColumn('reminded_at'));
        Schema::table('hospitals', fn (Blueprint $t) => $t->dropColumn('sort_order'));
    }
};
