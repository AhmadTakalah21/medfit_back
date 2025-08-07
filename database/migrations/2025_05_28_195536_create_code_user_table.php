<?php

use App\Enums\CodeUserStatusEnum;
use App\Models\Code;
use App\Models\User;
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
        Schema::create('code_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->index()->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('code_id')->index()->constrained('codes')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('status')->default(CodeUserStatusEnum::ACTIVE->value)->index();

            $table->unique(['user_id', 'code_id', 'status']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('code_user');
    }
};
