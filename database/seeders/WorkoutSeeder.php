<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Workout;
use Illuminate\Queue\Worker;

class WorkoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Using Eloquent model for automatic created_at and updated_at 
        //https://laravel.com/docs/11.x/eloquent#inserts. Inserting and Updating Models" → "Inserts"
        Workout::create([
            'title' => 'Morning Run',
            'type' => 'cardio',
            'duration' => 30,
            'calories' => 300,
            'difficulty' => 'beginner',
            'date' => '2025-10-01',
            'notes' => 'Felt great, nice weather.'
        ]);

        Workout::create([
            'title' => 'Strength Training',
            'type' => 'strength',
            'duration' => 45,
            'calories' => 400,
            'difficulty' => 'intermediate',
            'date' => '2025-10-02',
            'notes' => 'Increased weights on squats.'
        ]);

        // Generate additional random workouts using factory
        // Documentation: https://laravel.com/docs/11.x/eloquent-factories
        Workout::factory()->count(50)->create();
    }
}
