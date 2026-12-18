<?php

namespace App\Http\Requests;

class UpdateRecipeRequest extends StoreRecipeRequest
{
    /**
     * Only the recipe's owner or an admin can update it
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('recipe'));
    }
}
