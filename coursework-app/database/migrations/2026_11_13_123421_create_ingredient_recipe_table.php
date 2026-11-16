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
        Schema::create('ingredient_recipe', function (Blueprint $table) {
            $table->id(); // Id kept instead of composite key, to allow for same ingredient to appear multiple times

            $table->foreignId('recipe_id')->constrained('recipes')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('ingredient_id')->constrained('ingredients')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('unit_id')->nullable()->constrained('units')->restrictOnDelete()->cascadeOnUpdate();

            $table->decimal('quantity', 9, 4)->nullable(); // Allows up to 99,999.9999
            $table->string('preparation')->nullable(); // e.g finely chopped
            $table->unsignedSmallInteger('position'); // Order in list

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredient_recipe');
    }
};
