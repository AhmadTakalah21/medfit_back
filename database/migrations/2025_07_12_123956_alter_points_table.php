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
        Schema::table('points', function(Blueprint $table) {
            $table->renameColumn('number', 'points');
            $table->foreignIdFor(User::class, 'subscriber_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('points', function(Blueprint $table) {
            $table->renameColumn('points', 'number');
            $table->dropForeignIdFor(User::class, 'subscriber_id');
        });
    }
};
