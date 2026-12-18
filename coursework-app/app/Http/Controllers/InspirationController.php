<?php

namespace App\Http\Controllers;

use App\Contracts\RecipeInspirationSource;
use Inertia\Inertia;

class InspirationController extends Controller
{
    /**
     * Show a random meal from mealDB
     */
    public function __invoke(RecipeInspirationSource $source)
    {
        return Inertia::render('Inspiration', [
            'meal' => $source->random(),
        ]);
    }
}
