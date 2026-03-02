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
        Schema::create('match_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->cascadeOnDelete();
            $table->foreignId('fighter_id')->nullable()->constrained('fighters')->nullOnDelete();
            $table->unsignedTinyInteger('round')->default(1);
            $table->enum('type', ['point', 'foul'])->default('point');
            $table->unsignedSmallInteger('time_start');  // seconds
            $table->unsignedSmallInteger('time_end')->nullable();
            $table->tinyInteger('score_delta')->default(1);
            $table->string('label');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_events');
    }
};
