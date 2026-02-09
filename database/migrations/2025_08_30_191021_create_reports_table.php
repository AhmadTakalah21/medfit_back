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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->integer('age');
            $table->decimal('length', 10, 2);
            $table->decimal('weight_before_subscription', 10, 2);
            $table->string('health_evaluation');
            $table->string('psycology_evaluation');
            $table->string('behavior_evaluation');
            $table->decimal('current_weight', 10, 2);
            $table->integer('received_plans_count');
            $table->foreignId('coach_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('doctor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('psychologist_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('dietitian_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
