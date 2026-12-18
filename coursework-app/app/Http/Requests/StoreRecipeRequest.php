<?php

namespace App\Http\Requests;

use App\Models\Recipe;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRecipeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Recipe::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'method' => ['required', 'string', 'max:10000'],
            'prep_minutes' => ['nullable', 'integer', 'min:0', 'max:1440'],
            'cook_minutes' => ['nullable', 'integer', 'min:0', 'max:1440'],
            'servings' => ['required', 'integer', 'min:1', 'max:50'],
            'tags' => ['array', 'max:5'],
            'tags.*' => ['integer', 'exists:tags,id'],
            'ingredients' => ['required', 'array', 'max:50'],
            'ingredients.*.name' => ['required', 'string', 'max:100'],
            // quantity and unit are both or neither, so "to taste" (both empty) is valid
            'ingredients.*.quantity' => ['nullable', 'required_with:ingredients.*.unit_id', 'decimal:0,4', 'gt:0', 'max:99999.9999'],
            'ingredients.*.unit_id' => ['nullable', 'required_with:ingredients.*.quantity', 'integer', 'exists:units,id'],
            'ingredients.*.preparation' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * Custom messages for the ingredient rules
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ingredients.required' => 'Add at least one ingredient.',
            'ingredients.*.quantity.required_with' => 'Add a quantity, or clear the unit if it\'s "to taste".',
            'ingredients.*.unit_id.required_with' => 'Choose a unit, or clear the quantity if it\'s "to taste".',
        ];
    }
}
