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
        // Pivot between users and recipes. Custom name to avoid confilct with bookmarks table if both used conventional recipe_user name.
        Schema::create('favourites', function (Blueprint $table) {

            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('recipe_id')->constrained('recipes')->cascadeOnDelete()->cascadeOnUpdate();

            $table->primary(['user_id', 'recipe_id']);
            $table->index('recipe_id'); // Speed up querying of favourites by recipe_id, including for cascading deletion.

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favourites');
    }
};
