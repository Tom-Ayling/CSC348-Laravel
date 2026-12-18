<?php

namespace App\Models;

use App\Enums\UnitType;
use Database\Factories\IngredientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

#[Fillable(['default_unit_id', 'name'])]
class Ingredient extends Model
{
    /** @use HasFactory<IngredientFactory> */
    use HasFactory;

    /**
     * get an ingredient by name, ignoring case, or create it
     */
    public static function findOrCreateByName(string $name, ?int $unitId = null): static
    {
        $name = Str::squish($name);

        $existing = static::whereRaw('lower(name) = ?', [Str::lower($name)])->first();

        if ($existing) {
            return $existing;
        }

        $ingredient = new static(['name' => $name]);
        $ingredient->default_unit_id = $unitId ?? Unit::where('type', UnitType::Count)->orderBy('id')->value('id');
        $ingredient->url_slug = static::uniqueSlug($name);
        $ingredient->save();

        return $ingredient;
    }

    /**
     * generate a unique url slug
     */
    private static function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'ingredient';
        $slug = $base;

        for ($i = 2; static::where('url_slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }

    /**
     * The categories this ingredient belongs to
     *
     * @return BelongsToMany<IngredientCategory, $this>
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(IngredientCategory::class)->withTimestamps();
    }

    /**
     * The unit this ingredient is measured in by default
     *
     * @return BelongsTo<Unit, $this>
     */
    public function defaultUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'default_unit_id');
    }

    /**
     * The recipes that use this ingredient, with quantity, unit and preparation on the pivot
     *
     * @return BelongsToMany<Recipe, $this, IngredientRecipe>
     */
    public function recipes(): BelongsToMany
    {
        return $this->belongsToMany(Recipe::class)
            ->using(IngredientRecipe::class) // Custom pivot model used so that the pivot can casts its quantity
            ->withPivot(['id', 'unit_id', 'quantity', 'preparation', 'position'])
            ->withTimestamps();
    }
}
