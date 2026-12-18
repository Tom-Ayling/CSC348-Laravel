<?php

namespace App\Http\Controllers;

use App\Enums\ModerationActionType;
use App\Http\Requests\StoreRecipeRequest;
use App\Http\Requests\UpdateRecipeRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Ingredient;
use App\Models\ModerationAction;
use App\Models\Recipe;
use App\Models\Tag;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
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
    public function create(Request $request): Response
    {
        Gate::authorize('create', Recipe::class);

        return Inertia::render('recipes/Create', [
            ...$this->formOptions(),
            'prefillTitle' => $request->string('title')->trim()->limit(120, '')->toString(), // from ?title=, e.g. the inspiration page
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRecipeRequest $request): RedirectResponse
    {
        $recipe = new Recipe($request->safe()->except(['tags', 'ingredients', 'image']));

        $recipe->image_path = $request->file('image')?->store('recipes', 'public');

        // all or nothing: never a recipe saved without its tags or ingredients
        DB::transaction(function () use ($request, $recipe): void {
            $request->user()->recipes()->save($recipe);

            $recipe->tags()->sync($request->validated('tags', []));
            $recipe->replaceIngredients($request->validated('ingredients'));
        });

        return to_route('recipes.show', $recipe)->with('success', 'Recipe created.');
    }

    /**
     * Display the specified Recipe
     */
    public function show(Request $request, Recipe $recipe): Response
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
            'canComment' => Gate::allows('create', Comment::class),
            'can' => [
                'update' => Gate::allows('update', $recipe),
                'delete' => Gate::allows('delete', $recipe),
                'feature' => Gate::allows('feature', $recipe),
                'hide' => Gate::allows('hide', $recipe),
            ],
            'favourited' => $request->user()?->favouriteRecipes()->whereKey($recipe->id)->exists() ?? false,
        ]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recipe $recipe): Response
    {
        Gate::authorize('update', $recipe);

        return Inertia::render('recipes/Edit', [
            'recipe' => [
                ...$recipe->only(['title', 'url_slug', 'description', 'method', 'prep_minutes', 'cook_minutes', 'servings', 'image_url']),
                'tag_ids' => $recipe->tags()->pluck('tags.id'),
                // ingredients() is ordered by position, so the rows come back in the saved order
                'ingredients' => $recipe->ingredients->map(fn (Ingredient $ingredient): array => [
                    'name' => $ingredient->name,
                    'quantity' => $ingredient->pivot->quantity === null ? null : (float) $ingredient->pivot->quantity, // "200.0000" becomes 200
                    'unit_id' => $ingredient->pivot->unit_id,
                    'preparation' => $ingredient->pivot->preparation,
                ]),
            ],
            ...$this->formOptions(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRecipeRequest $request, Recipe $recipe): RedirectResponse
    {
        $recipe->fill($request->safe()->except(['tags', 'ingredients', 'image']));

        $oldImage = null;
        if ($request->hasFile('image')) {
            $oldImage = $recipe->image_path;
            $recipe->image_path = $request->file('image')->store('recipes', 'public');
        }

        DB::transaction(function () use ($request, $recipe): void {
            $recipe->save();

            $recipe->tags()->sync($request->validated('tags', []));
            $recipe->replaceIngredients($request->validated('ingredients'));
        });

        // Only delete old file after new one is saved
        if ($oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return to_route('recipes.show', $recipe)->with('success', 'Recipe updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recipe $recipe): RedirectResponse
    {
        Gate::authorize('delete', $recipe);

        $recipe->delete();

        if ($recipe->image_path) {
            Storage::disk('public')->delete($recipe->image_path);
        }

        return to_route('recipes.index')->with('success', 'Recipe deleted.');
    }

    /**
     * feature or unfeature a recipe
     */
    public function feature(Request $request, Recipe $recipe): RedirectResponse
    {
        Gate::authorize('feature', $recipe);

        $recipe->featured_at = $recipe->featured_at ? null : now();
        $recipe->save();

        ModerationAction::record($recipe, $request->user(), $recipe->featured_at ? ModerationActionType::Featured : ModerationActionType::Unfeatured);

        return back()->with('success', $recipe->featured_at ? 'Recipe featured.' : 'Recipe no longer featured.');
    }

    /**
     * Hide a recipe from everyone but moderators and above or show it again
     */
    public function hide(Request $request, Recipe $recipe): RedirectResponse
    {
        Gate::authorize('hide', $recipe);

        $recipe->hidden_at = $recipe->hidden_at ? null : now();
        $recipe->save();

        ModerationAction::record($recipe, $request->user(), $recipe->hidden_at ? ModerationActionType::Hidden : ModerationActionType::Unhidden);

        return back()->with('success', $recipe->hidden_at ? 'Recipe hidden.' : 'Recipe visible again.');
    }

    /**
     * Add or remove a recipe from the user's favourites
     */
    public function favourite(Request $request, Recipe $recipe): RedirectResponse
    {
        $request->user()->favouriteRecipes()->toggle($recipe->id);

        return back();
    }

    /**
     * tags, ingredient suggestions and units for the recipe form
     *
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'tags' => Tag::orderBy('name')->get(['id', 'name']),
            'ingredientOptions' => Ingredient::orderBy('name')->get(['id', 'name', 'default_unit_id']),
            'units' => Unit::orderBy('name')->get(['id', 'name', 'abbreviation']),
        ];
    }
}
