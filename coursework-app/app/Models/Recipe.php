<?php

namespace App\Models;

use Database\Factories\RecipeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['title', 'description', 'method', 'prep_minutes', 'cook_minutes', 'servings'])]
class Recipe extends Model
{
    /** @use HasFactory<RecipeFactory> */
    use HasFactory;

    /**
     * Accessors added when the recipe is converted to an array or JSON
     *
     * @var list<string>
     */
    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            // Ensure numbers are returned as ints
            'prep_minutes' => 'integer',
            'cook_minutes' => 'integer',
            'servings' => 'integer',
            // Ensure dates are returned as objects not strings
            'featured_at' => 'datetime',
            'hidden_at' => 'datetime',
        ];
    }

    /**
     * The public url for the recipes image, null if it doesn't have one
     *
     * @return Attribute<string|null, never>
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if ($this->image_path) {
                return Storage::url($this->image_path);
            }

            return null;
        });
    }

    /**
     * Give new recipes a unique slug from their title
     */
    protected static function booted(): void
    {
        static::creating(function (Recipe $recipe) {
            $recipe->url_slug ??= static::uniqueSlug($recipe->title);
        });
    }

    /**
     * generate a URL slug from a recipe title. adding -1, -2 etc... if needed
     */
    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'recipe';
        $slug = $base;
        $suffix = 1;

        while (static::where('url_slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    /**
     * Replace the ingredient list, in the order given creating missing ingredients
     * detach and attach rather than sync(), to stop rows merging for same ingredient
     *
     * @param  array<int, array{name: string, quantity?: string|null, unit_id?: int|string|null, preparation?: string|null}>  $rows
     */
    public function replaceIngredients(array $rows): void
    {
        DB::transaction(function () use ($rows): void {
            $this->ingredients()->detach();

            foreach (array_values($rows) as $i => $row) {
                $unitId = isset($row['unit_id']) ? (int) $row['unit_id'] : null;
                $ingredient = Ingredient::findOrCreateByName($row['name'], $unitId);

                $this->ingredients()->attach($ingredient->id, [
                    'unit_id' => $unitId,
                    'quantity' => $row['quantity'] ?? null,
                    'preparation' => $row['preparation'] ?? null,
                    'position' => $i + 1,
                ]);
            }
        });
    }

    /**
     * Use the slug in urls instead of the id
     */
    public function getRouteKeyName(): string
    {
        return 'url_slug';
    }

    /**
     * only include recipes that have not been hidden
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->whereNull('hidden_at');
    }

    /**
     * The columns, counts and relationships needed for a recipe card
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function forCard(Builder $query): void
    {
        $query->select([
            'id',
            'user_id',  // user_id and id for eager loading
            'title',
            'url_slug',
            'featured_at',
            'created_at',
            'prep_minutes',
            'cook_minutes',
            'servings',
            'image_path',

        ])->with([
            'user:id,username',
            'user.profile:id,user_id,display_name',
            'tags',

        ])->withCount([
            'comments',
            'favouritedBy',
        ]);
    }

    /**
     * The user who posted this recipe
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * All comments on this recipe, including replies
     *
     * @return HasMany<Comment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * The tags on this recipe
     *
     * @return BelongsToMany<Tag, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    /**
     * The recipe's ingredient list in order
     *
     * @return BelongsToMany<Ingredient, $this, IngredientRecipe>
     */
    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class)
            ->using(IngredientRecipe::class) // Custom pivot model used so that the pivot can cast its quantity
            ->withPivot(['id', 'unit_id', 'quantity', 'preparation', 'position'])
            ->withTimestamps()
            ->orderByPivot('position');
    }

    /**
     * The users that have favourited this recipe
     *
     * @return BelongsToMany<User, $this>
     */
    public function favouritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favourites')->withTimestamps();
    }

    /**
     * The users that have bookmarked this recipe
     *
     * @return BelongsToMany<User, $this>
     */
    public function bookmarkedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps();
    }

    /**
     * The moderation actions taken on this recipe
     *
     * @return MorphMany<ModerationAction, $this>
     */
    public function moderationActions(): MorphMany
    {
        return $this->morphMany(ModerationAction::class, 'subject');
    }
}
