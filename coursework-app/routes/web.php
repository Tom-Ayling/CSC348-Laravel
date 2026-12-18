<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\InspirationController;
use App\Http\Controllers\ModerationLogController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/recipes')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('recipes', RecipeController::class)->except(['index', 'show']); // generate routes for all resources in the controller except index and show

    Route::patch('recipes/{recipe}/feature', [RecipeController::class, 'feature'])->name('recipes.feature');
    Route::patch('recipes/{recipe}/hide', [RecipeController::class, 'hide'])->name('recipes.hide');
    Route::post('recipes/{recipe}/favourite', [RecipeController::class, 'favourite'])->name('recipes.favourite');

    Route::resource('recipes.comments', CommentController::class)
        ->shallow()
        ->only(['store', 'update', 'destroy']);

    Route::get('inspiration', InspirationController::class)->name('inspiration');
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

});

Route::resource('recipes', RecipeController::class)->only(['index', 'show']);

Route::get('users/{user:username}', [UserController::class, 'show'])->name('users.show');

Route::get('moderation/log', ModerationLogController::class)->middleware('can:moderate')->name('moderation.log');

require __DIR__.'/settings.php';
