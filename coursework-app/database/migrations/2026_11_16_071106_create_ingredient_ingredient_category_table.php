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
        Schema::create('ingredient_ingredient_category', function (Blueprint $table) {

            $table->foreignId('ingredient_id')->constrained('ingredients')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('ingredient_category_id')->constrained('ingredient_categories')->cascadeOnDelete()->cascadeOnUpdate();

            $table->primary(['ingredient_id', 'ingredient_category_id']);
            $table->index('ingredient_category_id'); // Fast lookups for ingredients in this category

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredient_ingredient_category');
    }
};
