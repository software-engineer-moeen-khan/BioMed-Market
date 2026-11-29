<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospitals', function (Blueprint $t) {
            $t->id();
            $t->string('name', 150);
            $t->string('speciality', 150)->nullable();
            $t->string('city', 100)->index();
            $t->string('address');
            $t->string('phone', 30)->nullable();
            $t->string('email', 150)->nullable();
            $t->string('website')->nullable();
            $t->string('logo')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospitals');
    }
};
