<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRecipeRequest;
use App\Http\Requests\UpdateRecipeRequest;
use App\Http\Resources\CommentResource;
use App\Models\Recipe;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;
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
            'canCreate' => Gate::allows('create', Recipe::class),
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
        abort_if($recipe->hidden_at !== null && Gate::denies('hide', $recipe), 404);

        $recipe->load([
            'user:id,username',
            'user.profile:id,user_id,display_name',
            'tags',
            'ingredients',
        ]);
        $ingredients = new Collection($recipe->ingredients->pluck('pivot'));
        $ingredients->load('unit');

        // Each level of a thread if a dleted comment has replies, the comment is shown as [comment deleted] so replies make sense,
        $thread = fn ($query) => $query
            ->withTrashed()
            ->where(fn ($query) => $query->whereNull('comments.deleted_at')->orWhereHas('replies')) // keep a comment if it has replies or is not deleted
            ->with(['user:id,username', 'user.profile:id,user_id,display_name'])
            ->oldest();

        // Loaded separately, not onto $recipe, so raw comments (and deleted text) are never serialised
        $comments = $recipe->comments()
            ->whereNull('parent_id')
            ->tap($thread)
            ->with([
                'replies' => $thread,
                'replies.replies' => $thread,
            ])
            ->get();

        return Inertia::render('recipes/Show', [
            'recipe' => $recipe,
            'comments' => CommentResource::collection($comments)->resolve(),
            'can' => [
                'update' => Gate::allows('update', $recipe),
                'delete' => Gate::allows('delete', $recipe),
                'feature' => Gate::allows('feature', $recipe),
                'hide' => Gate::allows('hide', $recipe),
            ],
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
