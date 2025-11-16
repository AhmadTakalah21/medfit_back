<?php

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
        Schema::create('information', function (Blueprint $table) {
            $table->id();
            $table->integer('age');
            $table->integer('weight');
            $table->integer('length');
            $table->text('chronic_diseases')->nullable();

            $table->float('waist_circumference', 5)->nullable(); // محيط الخصر
            $table->float('chest', 5)->nullable();               // الصدر
            $table->float('shoulder', 5)->nullable();            // الأكتاف
            $table->float('thigh_circumference', 5)->nullable(); // محيط الفخذ
            $table->float('forearm_circumference', 5)->nullable(); // محيط الزند

            $table->boolean('is_in_gym')->default(true);
            $table->string('train_problems')->nullable();

            $table->foreignId('user_id')->index()->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('information');
    }
};
