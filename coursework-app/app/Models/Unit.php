<?php

namespace App\Models;

use App\Enums\UnitType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'abbreviation', 'type', 'base_factor'])]
class Unit extends Model
{
    protected function casts(): array
    {
        return [
            'type' => UnitType::class, // Ensure UnitType is returned as an enum not string
            'base_factor' => 'decimal:6', // Ensure base_factor is returned as a decimal to avoid floating-point errors
        ];
    }

    /**
     * The ingredients measured in this unit by default
     *
     * @return HasMany<Ingredient, $this>
     */
    public function ingredients(): HasMany
    {
        return $this->hasMany(Ingredient::class, 'default_unit_id');
    }
}
