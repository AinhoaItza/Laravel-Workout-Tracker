<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Workout;
use App\Models\Exercise;

class WorkoutSeeder extends Seeder
{
    /**
     * Seed realistic workouts with exercises for all difficulty levels
     * Creates workouts distributed across all difficulties for each user
     */
    public function run(): void
    {
        // Get users created by UserSeeder
        $ana = User::where('email', 'ana@example.com')->first();
        $bob = User::where('email', 'bob@example.com')->first();
        $admin = User::where('email', 'admin@example.com')->first();

        // ========================================
        // MANUAL REALISTIC WORKOUTS WITH EXERCISES
        // ========================================

        // Using Eloquent model for automatic created_at and updated_at 
        // https://laravel.com/docs/11.x/eloquent#inserts
        
        // Ana's Beginner Workout 1
        $morningRun = Workout::create([
            'user_id' => $ana->id,
            'title' => 'Morning Run',
            'type' => 'cardio',
            'duration' => 30,
            'calories' => 300,
            'difficulty' => 'beginner',
            'date' => now()->subDays(2),
            'notes' => 'Felt great, nice weather. Maintained steady pace throughout.'
        ]);

        Exercise::create(['workout_id' => $morningRun->id, 'name' => 'Warm-up Jog', 'sets' => 1, 'reps' => 1, 'duration' => 5, 'notes' => 'Easy pace, dynamic stretching']);
        Exercise::create(['workout_id' => $morningRun->id, 'name' => 'Steady Run', 'sets' => 1, 'reps' => 1, 'duration' => 20, 'notes' => 'Maintained 6 min/km pace']);
        Exercise::create(['workout_id' => $morningRun->id, 'name' => 'Hill Repeats', 'sets' => 3, 'reps' => 1, 'duration' => 2, 'notes' => 'Sprint up, walk down']);
        Exercise::create(['workout_id' => $morningRun->id, 'name' => 'Cool Down Walk', 'sets' => 1, 'reps' => 1, 'duration' => 5, 'notes' => 'Slow walk with stretching']);

        // Ana's Beginner Workout 2
        $yoga = Workout::create([
            'user_id' => $ana->id,
            'title' => 'Basic Yoga Session',
            'type' => 'flexibility',
            'duration' => 45,
            'calories' => 150,
            'difficulty' => 'beginner',
            'date' => now()->subDays(5),
            'notes' => 'Relaxing session focusing on flexibility and breathing.'
        ]);

        Exercise::create(['workout_id' => $yoga->id, 'name' => 'Sun Salutations', 'sets' => 3, 'reps' => 5, 'duration' => 15, 'notes' => 'Smooth transitions']);
        Exercise::create(['workout_id' => $yoga->id, 'name' => 'Warrior Poses', 'sets' => 2, 'reps' => 8, 'duration' => 10, 'notes' => 'Hold 30 seconds each']);
        Exercise::create(['workout_id' => $yoga->id, 'name' => 'Child Pose', 'sets' => 1, 'reps' => 1, 'duration' => 5, 'notes' => 'Deep breathing']);
        Exercise::create(['workout_id' => $yoga->id, 'name' => 'Savasana', 'sets' => 1, 'reps' => 1, 'duration' => 10, 'notes' => 'Final relaxation']);

        // Bob's Intermediate Workout 1
        $strength = Workout::create([
            'user_id' => $bob->id,
            'title' => 'Strength Training',
            'type' => 'strength',
            'duration' => 45,
            'calories' => 400,
            'difficulty' => 'intermediate',
            'date' => now()->subDays(4),
            'notes' => 'Increased weights on squats. Focused on chest and arms.'
        ]);

        Exercise::create(['workout_id' => $strength->id, 'name' => 'Bench Press', 'sets' => 4, 'reps' => 10, 'duration' => 10, 'notes' => '60kg working weight']);
        Exercise::create(['workout_id' => $strength->id, 'name' => 'Squats', 'sets' => 4, 'reps' => 8, 'duration' => 15, 'notes' => '80kg, increased from last week']);
        Exercise::create(['workout_id' => $strength->id, 'name' => 'Dumbbell Rows', 'sets' => 3, 'reps' => 12, 'duration' => 12, 'notes' => '20kg each hand']);
        Exercise::create(['workout_id' => $strength->id, 'name' => 'Shoulder Press', 'sets' => 3, 'reps' => 10, 'duration' => 10, 'notes' => '25kg barbell']);

        // Admin's Advanced Workout 1
        $hiit = Workout::create([
            'user_id' => $admin->id,
            'title' => 'HIIT Workout',
            'type' => 'cardio',
            'duration' => 20,
            'calories' => 350,
            'difficulty' => 'advanced',
            'date' => now()->subDays(1),
            'notes' => 'Intense but effective. Pushed to max heart rate.'
        ]);

        Exercise::create(['workout_id' => $hiit->id, 'name' => 'Burpees', 'sets' => 5, 'reps' => 15, 'duration' => 10, 'notes' => '30 sec rest between sets']);
        Exercise::create(['workout_id' => $hiit->id, 'name' => 'Mountain Climbers', 'sets' => 4, 'reps' => 40, 'duration' => 15, 'notes' => 'High knees, fast tempo']);
        Exercise::create(['workout_id' => $hiit->id, 'name' => 'Sprint Intervals', 'sets' => 6, 'reps' => 1, 'duration' => 1, 'notes' => '30 sec sprint, 30 sec rest']);
        Exercise::create(['workout_id' => $hiit->id, 'name' => 'Jump Squats', 'sets' => 4, 'reps' => 20, 'duration' => 20, 'notes' => 'Explosive power']);

        // ========================================
        // GENERATE ADDITIONAL RANDOM WORKOUTS
        // ========================================
        
        // Laravel 11 Factories for generating test data
        // Documentation: https://laravel.com/docs/11.x/eloquent-factories
        
        // ANA 
        // 8 beginner workouts
        Workout::factory()
            ->count(8)
            ->state(['user_id' => $ana->id, 'difficulty' => 'beginner'])
            ->create()
            ->each(function ($workout) {
                Exercise::factory()->count(rand(4, 6))->create([
                    'workout_id' => $workout->id,
                ]);
            });

        // 8 intermediate workouts for Ana
        Workout::factory()
            ->count(8)
            ->state(['user_id' => $ana->id, 'difficulty' => 'intermediate'])
            ->create()
            ->each(function ($workout) {
                Exercise::factory()->count(rand(4, 6))->create([
                    'workout_id' => $workout->id,
                ]);
            });

        // 6 advanced workouts for Ana
        Workout::factory()
            ->count(6)
            ->state(['user_id' => $ana->id, 'difficulty' => 'advanced'])
            ->create()
            ->each(function ($workout) {
                Exercise::factory()->count(rand(4, 6))->create([
                    'workout_id' => $workout->id,
                ]);
            });

        // BOB 
        // 8 beginner workouts
        Workout::factory()
            ->count(8)
            ->state(['user_id' => $bob->id, 'difficulty' => 'beginner'])
            ->create()
            ->each(function ($workout) {
                Exercise::factory()->count(rand(4, 7))->create([
                    'workout_id' => $workout->id,
                ]);
            });

        // 8 intermediate workouts for Bob
        Workout::factory()
            ->count(8)
            ->state(['user_id' => $bob->id, 'difficulty' => 'intermediate'])
            ->create()
            ->each(function ($workout) {
                Exercise::factory()->count(rand(4, 7))->create([
                    'workout_id' => $workout->id,
                ]);
            });

        // 6 advanced workouts for Bob
        Workout::factory()
            ->count(6)
            ->state(['user_id' => $bob->id, 'difficulty' => 'advanced'])
            ->create()
            ->each(function ($workout) {
                Exercise::factory()->count(rand(4, 7))->create([
                    'workout_id' => $workout->id,
                ]);
            });

        // ADMIN 
        // 6 beginner workouts
        Workout::factory()
            ->count(6)
            ->state(['user_id' => $admin->id, 'difficulty' => 'beginner'])
            ->create()
            ->each(function ($workout) {
                Exercise::factory()->count(rand(5, 8))->create([
                    'workout_id' => $workout->id,
                ]);
            });

        // 6 intermediate workouts for Admin
        Workout::factory()
            ->count(6)
            ->state(['user_id' => $admin->id, 'difficulty' => 'intermediate'])
            ->create()
            ->each(function ($workout) {
                Exercise::factory()->count(rand(5, 8))->create([
                    'workout_id' => $workout->id,
                ]);
            });

        // 6 advanced workouts for Admin
        Workout::factory()
            ->count(6)
            ->state(['user_id' => $admin->id, 'difficulty' => 'advanced'])
            ->create()
            ->each(function ($workout) {
                Exercise::factory()->count(rand(5, 8))->create([
                    'workout_id' => $workout->id,
                ]);
            });
    }
}