<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meal_plan_day_meal', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('meal_plan_day_id')->index();
            $table->unsignedBigInteger('meal_id')->index();
            $table->foreign('meal_plan_day_id')->references('id')->on('meal_plan_days')->onDelete('cascade');
            $table->foreign('meal_id')->references('id')->on('meals')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_plan_day_meal');
    }
};
