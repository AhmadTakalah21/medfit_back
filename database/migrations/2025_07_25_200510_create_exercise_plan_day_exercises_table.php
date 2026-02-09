<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exercise_plan_day_exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exercise_plan_day_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exercise_id')->index()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exercise_plan_day_exercises');
    }
};
