<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comic_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('comic_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['reading', 'completed', 'plan_to_read', 'dropped'])->default('plan_to_read');
            $table->unsignedInteger('current_chapter')->default(0);
            $table->unsignedInteger('current_volume')->default(0);
            $table->unsignedTinyInteger('personal_rating')->nullable();
            $table->text('review_notes')->nullable();
            $table->date('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'comic_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_logs');
    }
};
