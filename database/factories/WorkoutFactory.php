<?php

namespace Database\Factories;

use App\Models\Workout;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Workout>
 * 
 * Documentation: https://laravel.com/docs/11.x/eloquent-factories#defining-model-factories
 */
class WorkoutFactory extends Factory
{
    protected $model = Workout::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'type' => fake()->randomElement(['cardio', 'strength', 'flexibility', 'balance']),
            'duration' => fake()->numberBetween(10, 120), // duration in minutes
            'calories' => fake()->numberBetween(50, 1000),
            'difficulty' => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
            'date' => fake()->dateTimeBetween('-1 year', 'now'),
            'notes' => fake()->paragraph(2, true),
        ];
    }
}
