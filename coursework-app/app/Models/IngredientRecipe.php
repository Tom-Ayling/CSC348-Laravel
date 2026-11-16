<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * A single entry in a recipe's ingredients list. e.g 100ml water, room temp
 */
class IngredientRecipe extends Pivot
{
    protected $table = 'ingredient_recipe';

    // auto-incrementing id instead of composite key to allow for the same ingredient to appear multiple times
    public $incrementing = true;

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4', // Preserves precision by returning a decimal string
        ];
    }

    /**
     * The unit the quantity is measured in. null for quantities like to taste
     *
     * @return BelongsTo<Unit, $this>
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
