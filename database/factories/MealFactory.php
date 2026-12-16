<?php

namespace Database\Factories;

use App\Models\Meal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Meal>
 */
class MealFactory extends Factory
{
    protected $model = Meal::class;

    public function definition(): array
    {
        $categories = ['Breakfast', 'Lunch', 'Dinner', 'Snack'];

        return [
            'name' => fake()->words(3, true),
            'category' => fake()->randomElement($categories),
            'calories' => fake()->numberBetween(150, 750),
            'protein' => fake()->randomFloat(1, 5, 55),
            'description' => fake()->sentence(10),
        ];
    }
}