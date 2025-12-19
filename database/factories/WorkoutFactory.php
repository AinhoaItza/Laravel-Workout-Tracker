<?php

namespace Database\Factories;

use App\Models\Workout;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Workout>
 * 
 * Simple factory for generating workout test data
 * Documentation: https://laravel.com/docs/11.x/eloquent-factories
 */
class WorkoutFactory extends Factory
{
    protected $model = Workout::class;

    public function definition(): array
    {
        return [
            'title' => fake()->randomElement([
                'Morning Run', 'Strength Training', 'Yoga Session', 'HIIT Workout',
                'Evening Jog', 'Upper Body Day', 'Cycling Session', 'Swimming Laps',
                'Leg Day', 'Stretching', 'Boxing Training', 'Core Workout'
            ]),
            'type' => fake()->randomElement(['cardio', 'strength', 'flexibility', 'balance']),
            'duration' => fake()->numberBetween(20, 90),
            'calories' => fake()->numberBetween(150, 600),
            'difficulty' => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
            'date' => fake()->dateTimeBetween('-30 days', 'now'),
            'notes' => fake()->optional(0.7)->sentence(),
        ];
    }
}
