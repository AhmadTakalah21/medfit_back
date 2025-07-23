<?php

use App\Enums\MealTypeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('type', [
                MealTypeEnum::BREAKFAST->value,
                MealTypeEnum::LUNCH->value,
                MealTypeEnum::DINNER->value,
                MealTypeEnum::SNACK->value,
            ]);
            $table->string('link')->nullable();
            $table->unsignedBigInteger('dietitian_id')->index();
            $table->foreign('dietitian_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meals');
    }
};
