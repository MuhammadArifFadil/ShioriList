<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anime_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('anime_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['watching', 'completed', 'plan_to_watch', 'dropped'])->default('plan_to_watch');
            $table->unsignedInteger('current_episode')->default(0);
            $table->unsignedTinyInteger('personal_rating')->nullable();
            $table->text('review_notes')->nullable();
            $table->date('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'anime_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anime_logs');
    }
};
