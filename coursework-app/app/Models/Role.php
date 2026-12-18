<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'label', 'description', 'level', 'is_default'])]
class Role extends Model
{
    /** lowest level for moderator */
    public const int MODERATOR_LEVEL = 2000;

    /** lowest level for admin */
    public const int ADMIN_LEVEL = 60000;

    protected function casts(): array
    {
        return [
            'level' => 'integer',      // Ensure level is returned as an int allowing for easy comparisons
            'is_default' => 'boolean', // Ensure is_default is returned as true/false, not 1/0
        ];
    }

    /**
     * The users that have this role
     *
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
