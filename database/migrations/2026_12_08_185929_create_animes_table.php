<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animes', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('mal_id')->unique();
            $table->string('title', 255);
            $table->string('image_url', 500)->nullable();
            $table->unsignedInteger('total_episodes')->nullable();
            $table->string('studio', 150)->nullable();
            $table->decimal('score_mal', 3, 2)->nullable();
            $table->text('synopsis')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animes');
    }
};
