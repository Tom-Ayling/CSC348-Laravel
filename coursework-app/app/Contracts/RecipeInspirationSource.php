<?php

namespace App\Contracts;

/**
 * A source of recipe ideas from theMealDB
 */
interface RecipeInspirationSource
{
    /**
     * get a random meal, or null if theMealDB can't be reached
     *
     * @return array{id: string, name: string, category: string|null, area: string|null, instructions: string, image_url: string|null, source_url: string|null, ingredients: list<array{name: string, measure: string}>}|null
     */
    public function random(): ?array;
}
