<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comics', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('mal_id')->unique();
            $table->enum('type', ['Manga', 'Manhwa', 'Manhua', 'One-shot', 'Novel'])->default('Manga');
            $table->string('title', 255);
            $table->string('image_url', 500)->nullable();
            $table->unsignedInteger('total_chapters')->nullable();
            $table->unsignedInteger('total_volumes')->nullable();
            $table->string('author', 150)->nullable();
            $table->decimal('score_mal', 3, 2)->nullable();
            $table->text('synopsis')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comics');
    }
};
