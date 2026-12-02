<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Uploaded files, used when FILES_IN_DATABASE is on (see App\Filesystem\DatabaseAdapter).
     */
    public function up(): void
    {
        Schema::create('stored_files', function (Blueprint $table) {
            $table->id();
            $table->string('path')->unique();
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size');
            $table->timestamps();
        });

        Schema::create('stored_file_chunks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stored_file_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('seq');
            $table->binary('data');
            $table->unique(['stored_file_id', 'seq']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stored_file_chunks');
        Schema::dropIfExists('stored_files');
    }
};
