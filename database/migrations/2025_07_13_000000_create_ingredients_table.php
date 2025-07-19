<?php

use App\Enums\UnitEnum;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('unit', [UnitEnum::GRAM->value, UnitEnum::ML->value, UnitEnum::PIECE->value]);
            $table->decimal('calories');
            $table->decimal('carbs');
            $table->decimal('proteins');
            $table->foreignIdFor(User::class, 'dietitian_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
