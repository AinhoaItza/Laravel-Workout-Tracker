<?php

namespace Database\Factories;

use App\Models\Exercise;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Exercise>
 */
class ExerciseFactory extends Factory
{
    /**
     * Define the model's default state.
     * Generates realistic exercise data for testing
     */
    public function definition(): array
    {
        $exerciseNames = [
            // Cardio exercises
            'Running', 'Jogging', 'Sprints', 'Jump Rope', 'Burpees', 'High Knees', 'Mountain Climbers',
            'Jumping Jacks', 'Box Jumps', 'Cycling', 'Rowing', 'Swimming',
            
            // Strength exercises
            'Push-ups', 'Pull-ups', 'Squats', 'Lunges', 'Deadlifts', 'Bench Press', 'Shoulder Press',
            'Bicep Curls', 'Tricep Dips', 'Planks', 'Leg Press', 'Chest Flyes', 'Lat Pulldowns',
            
            // Flexibility exercises
            'Stretching', 'Yoga Flow', 'Hip Openers', 'Hamstring Stretch', 'Shoulder Stretch',
            'Spinal Twists', 'Cat-Cow Pose', 'Downward Dog', 'Child Pose',
            
            // Core exercises
            'Crunches', 'Russian Twists', 'Leg Raises', 'Bicycle Crunches', 'Plank Hold',
        ];

        $hasTimer = fake()->boolean(40); // 40% chance to have duration

        return [
            'name' => fake()->randomElement($exerciseNames),
            'sets' => fake()->numberBetween(1, 5),
            'reps' => fake()->numberBetween(5, 20),
            'duration' => fake()->numberBetween(1, 10),
            'notes' => fake()->sentence(8)
        ];
    }
}