<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRecipeRequest;
use App\Http\Requests\UpdateRecipeRequest;
use App\Models\Recipe;
use Illuminate\Database\Eloquent\Collection;
use Inertia\Inertia;
use Inertia\Response;

class RecipeController extends Controller
{
    /**
     * Paginated list of visible recipes, featured first
     */
    public function index(): Response
    {
        $recipes = Recipe::query()
            ->visible()
            ->forCard()
            ->orderByDesc('featured_at')
            ->latest()
            ->orderByDesc('id') // tiebreaker for seeded recipes that share timestamp
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('recipes/Index', [
            'recipes' => $recipes,
        ]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRecipeRequest $request)
    {
        //
    }

    /**
     * Display the specified Recipe
     */
    public function show(Recipe $recipe): Response
    {
        abort_if($recipe->hidden_at !== null, 404);
        $recipe->load([
            'user:id,username',
            'user.profile:id,user_id,display_name',
            'tags',
            'ingredients',
        ]);
        $ingredients = new Collection($recipe->ingredients->pluck('pivot'));
        $ingredients->load('unit');

        return Inertia::render('recipes/Show', [
            'recipe' => $recipe,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recipe $recipe)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRecipeRequest $request, Recipe $recipe)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recipe $recipe)
    {
        //
    }
}
