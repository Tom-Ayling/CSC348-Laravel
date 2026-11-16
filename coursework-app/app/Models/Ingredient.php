<?php

namespace App\Models;

use Database\Factories\IngredientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['default_unit_id', 'name'])]
class Ingredient extends Model
{
    /** @use HasFactory<IngredientFactory> */
    use HasFactory;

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
