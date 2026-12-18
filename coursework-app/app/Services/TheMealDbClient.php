<?php

namespace App\Services;

use App\Contracts\RecipeInspirationSource;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;

/**
 * get recipe ideas from theMealDB
 */
class TheMealDbClient implements RecipeInspirationSource
{
    /**
     * TheMealDB gives each meal up to 20 numbered ingredient and measure fields
     */
    private const MAX_INGREDIENTS = 20;

    public function __construct(private readonly PendingRequest $http) {}

    /**
     * Get a random meal, or null when TheMealDB can't be reached
     */
    public function random(): ?array
    {
        try {
            $meal = $this->http->get('random.php')->throw()->json('meals.0');
        } catch (ConnectionException|RequestException $e) {
            report($e);

            return null;
        }

        return is_array($meal) ? $this->toMeal($meal) : null;
    }

    /**
     * Convert theMealDB's fields to fit with the apps data structure
     *
     * @param  array<string, mixed>  $meal
     */
    private function toMeal(array $meal): array
    {
        $ingredients = [];

        for ($i = 1; $i <= self::MAX_INGREDIENTS; $i++) {
            $ingredientName = trim((string) ($meal["strIngredient{$i}"] ?? ''));

            if ($ingredientName === '') {
                continue;
            }

            $ingredients[] = [
                'name' => $ingredientName,
                'measure' => trim((string) ($meal["strMeasure{$i}"] ?? '')),
            ];
        }

        return [
            'id' => (string) ($meal['idMeal'] ?? ''),
            'name' => (string) ($meal['strMeal'] ?? ''),
            'category' => $meal['strCategory'] ?? null,
            'area' => $meal['strArea'] ?? null,
            'instructions' => trim((string) ($meal['strInstructions'] ?? '')),
            'image_url' => $meal['strMealThumb'] ?? null,
            'source_url' => $meal['strSource'] ?? null,
            'ingredients' => $ingredients,
        ];
    }
}
