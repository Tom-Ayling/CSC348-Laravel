<?php

use App\Http\Controllers\RecipeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', '/recipes')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::resource('recipes', RecipeController::class)->except(['index', 'show']); // generate routes for all resources in the controller except index and show

});

Route::resource('recipes', RecipeController::class)->only(['index', 'show']);

Route::get('users/{user:username}', [UserController::class, 'show'])->name('users.show');

require __DIR__.'/settings.php';
