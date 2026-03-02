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
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('video_url');
            $table->string('event_name');
            $table->string('event_logo')->nullable();
            $table->unsignedInteger('match_number')->nullable();
            $table->string('court')->nullable();
            $table->string('division');
            $table->string('venue')->nullable();
            $table->string('venue_url')->nullable();
            $table->string('scoring_system')->nullable();
            $table->unsignedSmallInteger('blue_score')->default(0);
            $table->unsignedSmallInteger('red_score')->default(0);
            $table->unsignedInteger('likes_count')->default(0);
            $table->unsignedInteger('dislikes_count')->default(0);
            $table->string('center_referee')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
