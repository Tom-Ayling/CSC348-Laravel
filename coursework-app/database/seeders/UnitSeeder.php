<?php

namespace Database\Seeders;

use App\Enums\UnitType;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hard coded data. No factories as it doesn't make sense to randomly generate units
        // base factor is given as a string so exact values are used to avoid float approximation
        $units = [
            // Mass base unit g
            ['name' => 'gram', 'abbreviation' => 'g', 'type' => UnitType::Mass, 'base_factor' => '1'],
            ['name' => 'milligram', 'abbreviation' => 'mg', 'type' => UnitType::Mass, 'base_factor' => '0.001'],
            ['name' => 'kilogram', 'abbreviation' => 'kg', 'type' => UnitType::Mass, 'base_factor' => '1000'],
            ['name' => 'pound', 'abbreviation' => 'lb', 'type' => UnitType::Mass, 'base_factor' => '453.59237'],
            ['name' => 'ounce', 'abbreviation' => 'oz', 'type' => UnitType::Mass, 'base_factor' => '28.349523'], // Rounded from 28.349523125

            // Volume base unit ml
            ['name' => 'millilitre', 'abbreviation' => 'ml', 'type' => UnitType::Volume, 'base_factor' => '1'],
            ['name' => 'litre', 'abbreviation' => 'l', 'type' => UnitType::Volume, 'base_factor' => '1000'],
            ['name' => 'teaspoon', 'abbreviation' => 'tsp', 'type' => UnitType::Volume, 'base_factor' => '5'],
            ['name' => 'tablespoon', 'abbreviation' => 'tbsp', 'type' => UnitType::Volume, 'base_factor' => '15'],
            ['name' => 'metric cup', 'abbreviation' => 'cup', 'type' => UnitType::Volume, 'base_factor' => '250'],
            ['name' => 'pinch', 'abbreviation' => 'pinch', 'type' => UnitType::Volume, 'base_factor' => '0.31'], // Approximate

            // Length base unit cm
            ['name' => 'centimetre', 'abbreviation' => 'cm', 'type' => UnitType::Length, 'base_factor' => '1'],
            ['name' => 'inch', 'abbreviation' => 'in', 'type' => UnitType::Length, 'base_factor' => '2.54'],

            // Count (no base unit, so no factor)
            ['name' => 'whole', 'abbreviation' => 'whole', 'type' => UnitType::Count, 'base_factor' => null],
            ['name' => 'clove', 'abbreviation' => 'clove', 'type' => UnitType::Count, 'base_factor' => null],
            ['name' => 'slice', 'abbreviation' => 'slice', 'type' => UnitType::Count, 'base_factor' => null],
            ['name' => 'sprig', 'abbreviation' => 'sprig', 'type' => UnitType::Count, 'base_factor' => null],
            ['name' => 'handful', 'abbreviation' => 'handful', 'type' => UnitType::Count, 'base_factor' => null],
        ];

        foreach ($units as $unit) {
            Unit::updateOrCreate(['name' => $unit['name']], $unit); // Rerunning updates existing rows rather than breaking the unique constraints
        }
    }
}
