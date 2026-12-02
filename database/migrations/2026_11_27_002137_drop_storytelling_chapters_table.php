<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('storytelling_chapters');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('storytelling_chapters', function (Blueprint $table) {
            $table->id();
            $table->string('chapter_key')->unique();
            $table->string('title');
            $table->json('content')->nullable();
            $table->timestamps();
        });
    }
};
