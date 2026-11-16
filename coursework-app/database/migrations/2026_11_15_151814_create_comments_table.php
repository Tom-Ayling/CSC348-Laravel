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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('recipe_id')->constrained('recipes')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('parent_id')->nullable()->constrained('comments')->nullOnDelete()->cascadeOnUpdate();
            $table->text('comment_text');

            $table->timestamps();
            $table->softDeletes(); // Deleting a comment keeps its tuple so any replies stay intact

            // Indexes to speed up common queries, all in date order
            $table->index(['recipe_id', 'created_at']); // A recipe's comments
            $table->index(['parent_id', 'created_at']); // A comment's replies
            $table->index(['user_id', 'created_at']);   // A user's comments

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
