<?php

use App\Enums\WeekDayEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meal_plan_days', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('meal_plan_id')->index();
            $table->enum('day', [
                WeekDayEnum::SUNDAY->value,
                WeekDayEnum::MONDAY->value,
                WeekDayEnum::TUESDAY->value,
                WeekDayEnum::WEDNESDAY->value,
                WeekDayEnum::THURSDAY->value,
                WeekDayEnum::FRIDAY->value,
                WeekDayEnum::SATURDAY->value,
            ]);
            $table->foreign('meal_plan_id')->references('id')->on('meal_plans')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_plan_days');
    }
};
