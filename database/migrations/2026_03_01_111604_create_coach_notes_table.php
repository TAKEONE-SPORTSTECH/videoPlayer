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
        Schema::create('coach_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->cascadeOnDelete();
            $table->foreignId('fighter_id')->nullable()->constrained('fighters')->nullOnDelete();
            $table->string('emoji')->default('🔥');
            $table->unsignedSmallInteger('time_start');
            $table->unsignedSmallInteger('time_end')->nullable();
            $table->string('title');
            $table->text('note');
            $table->enum('priority', ['high', 'medium', 'low'])->default('medium');
            $table->string('coach_name');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coach_notes');
    }
};
