<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('engineers', function (Blueprint $t) {
            $t->string('email', 150)->nullable()->after('phone');
        });
        // Existing profiles start with the account email.
        foreach (DB::table('engineers')->join('users', 'users.id', '=', 'engineers.user_id')->get(['engineers.id', 'users.email']) as $row) {
            DB::table('engineers')->where('id', $row->id)->update(['email' => $row->email]);
        }
    }

    public function down(): void
    {
        Schema::table('engineers', fn (Blueprint $t) => $t->dropColumn('email'));
    }
};
