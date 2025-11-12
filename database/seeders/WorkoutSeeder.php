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

        Workout::create([
            'title' => 'Yoga Session',
            'type' => 'flexibility',
            'duration' => 60,
            'calories' => 200,
            'difficulty' => 'beginner',
            'date' => '2025-10-03',
            'notes' => 'Very relaxing and refreshing.'
        ]);

        Workout::create([
            'title' => 'Evening Walk',
            'type' => 'balance',
            'duration' => 20,
            'calories' => 100,
            'difficulty' => 'beginner',
            'date' => '2025-10-04',
            'notes' => 'Nice cool breeze.'
        ]);

        Workout::create([
            'title' => 'HIIT Training',
            'type' => 'cardio',
            'duration' => 25,
            'calories' => 300,
            'difficulty' => 'advanced',
            'date' => '2025-10-23',
            'notes' => 'Intense interval training',
        ]);

        workout::create([
            'title' => 'Pilates Class',
            'type' => 'flexibility',
            'duration' => 50,
            'calories' => 250,
            'difficulty' => 'intermediate',
            'date' => '2025-10-24',
            'notes' => 'Focused on core strength.',
        ]);

        Workout::create([
            'title' => 'Cycling',
            'type' => 'cardio',
            'duration' => 40,
            'calories' => 350,
            'difficulty' => 'intermediate',
            'date' => '2025-10-25',
            'notes' => 'Challenging uphill routes.',
        ]);

        Workout::create([
            'title' => 'Weight Lifting',
            'type' => 'strength',
            'duration' => 55,
            'calories' => 450,
            'difficulty' => 'advanced',
            'date' => '2025-10-26',
            'notes' => 'Personal best on deadlifts.',
        ]);

        Workout::create([
            'title' => 'Stretching Routine',
            'type' => 'flexibility',
            'duration' => 15,
            'calories' => 80,
            'difficulty' => 'beginner',
            'date' => '2025-10-27',
            'notes' => 'Good way to start the day.',
        ]);

        Workout::create([
            'title' => 'Balance Exercises',
            'type' => 'balance',
            'duration' => 30,
            'calories' => 150,
            'difficulty' => 'intermediate',
            'date' => '2025-10-28',
            'notes' => 'Improved stability and coordination.',
        ]);

        Workout::create([
            'title' => 'Swimming Laps',
            'type' => 'cardio',
            'duration' => 60,
            'calories' => 500,
            'difficulty' => 'advanced',
            'date' => '2025-10-29',
            'notes' => 'Great full-body workout.',
        ]);

        Workout::create([
            'title' => 'Bodyweight Exercises',
            'type' => 'strength',
            'duration' => 35,
            'calories' => 300,
            'difficulty' => 'beginner',
            'date' => '2025-10-30',
            'notes' => 'Focused on form and technique.',
        ]);

        Workout::create([
            'title' => 'Tai Chi Session',
            'type' => 'balance',
            'duration' => 45,
            'calories' => 200,
            'difficulty' => 'intermediate',
            'date' => '2025-10-31',
            'notes' => 'Calming and centering practice.',
        ]);

        Workout::create([
            'title' => 'CrossFit Workout',
            'type' => 'strength',
            'duration' => 50,
            'calories' => 600,
            'difficulty' => 'advanced',
            'date' => '2025-11-01',
            'notes' => 'High intensity and varied movements.',
        ]);
        
        Workout::create([
            'title' => 'Zumba Class',
            'type' => 'cardio',
            'duration' => 55,
            'calories' => 400,
            'difficulty' => 'intermediate',
            'date' => '2025-11-02',
            'notes' => 'Fun dance workout with great music.',
        ]);

        Workout::create([
            'title' => 'Meditation and Stretching',
            'type' => 'flexibility',
            'duration' => 20,
            'calories' => 70,
            'difficulty' => 'beginner',
            'date' => '2025-11-03',
            'notes' => 'Relaxing end to the day.',
        ]);

        Workout::create([
            'title' => 'Trail Running',
            'type' => 'cardio',
            'duration' => 70,
            'calories' => 700,
            'difficulty' => 'advanced',
            'date' => '2025-11-04',
            'notes' => 'Challenging terrain with great views.',
        ]);

        Workout::create([
            'title' => 'Kettlebell Workout',
            'type' => 'strength',
            'duration' => 40,
            'calories' => 350,
            'difficulty' => 'intermediate',
            'date' => '2025-11-05',
            'notes' => 'Focused on explosive movements.',
        ]);

        Workout::create([
            'title' => 'Foam Rolling and Mobility',
            'type' => 'flexibility',
            'duration' => 25,
            'calories' => 90,
            'difficulty' => 'beginner',
            'date' => '2025-11-06',
            'notes' => 'Helped with muscle recovery.',
        ]);

        Workout::create([
            'title' => 'Boxing Training',
            'type' => 'cardio',
            'duration' => 45,
            'calories' => 500,
            'difficulty' => 'advanced',
            'date' => '2025-11-07',
            'notes' => 'Intense cardio and strength workout.',
        ]);

        Workout::create([
            'title' => 'Core Strengthening',
            'type' => 'strength',
            'duration' => 30,
            'calories' => 250,
            'difficulty' => 'intermediate',
            'date' => '2025-11-08',
            'notes' => 'Focused on abs and lower back.',
        ]);

        Workout::create([
            'title' => 'Evening Yoga',
            'type' => 'flexibility',
            'duration' => 60,
            'calories' => 220,
            'difficulty' => 'beginner',
            'date' => '2025-11-09',
            'notes' => 'Great way to unwind before bed.',
        ]);

        Workout::create([
            'title' => 'Balance Board Exercises',
            'type' => 'balance',
            'duration' => 35,
            'calories' => 160,
            'difficulty' => 'intermediate',
            'date' => '2025-11-10',
            'notes' => 'Improved balance and core strength.',
        ]);

        Workout::create([
            'title' => 'Sprint Intervals',
            'type' => 'cardio',
            'duration' => 20,
            'calories' => 280,
            'difficulty' => 'advanced',
            'date' => '2025-11-11',
            'notes' => 'High intensity sprints with rest periods.',
        ]);

        Workout::create([
            'title' => 'Dumbbell Circuit',
            'type' => 'strength',
            'duration' => 50,
            'calories' => 400,
            'difficulty' => 'intermediate',
            'date' => '2025-11-12',
            'notes' => 'Full-body workout with dumbbells.',
        ]);

        Workout::create([
            'title' => 'Morning Stretch',
            'type' => 'flexibility',
            'duration' => 15,
            'calories' => 60,
            'difficulty' => 'beginner',
            'date' => '2025-11-13',
            'notes' => 'Quick stretch to start the day.',
        ]);

        Workout::create([
            'title' => 'Stability Ball Exercises',
            'type' => 'balance',
            'duration' => 30,
            'calories' => 140,
            'difficulty' => 'intermediate',
            'date' => '2025-11-14',
            'notes' => 'Focused on core stability.',
        ]);

        Workout::create([
            'title' => 'Rowing Machine',
            'type' => 'cardio',
            'duration' => 40,
            'calories' => 450,
            'difficulty' => 'advanced',
            'date' => '2025-11-15',
            'notes' => 'Great full-body cardio workout.',
        ]);

        Workout::create([
            'title' => 'TRX Suspension Training',
            'type' => 'strength',
            'duration' => 45,
            'calories' => 380,
            'difficulty' => 'intermediate',
            'date' => '2025-11-16',
            'notes' => 'Challenging bodyweight exercises.',
        ]);

        Workout::create([
            'title' => 'Dynamic Stretching',
            'type' => 'flexibility',
            'duration' => 20,
            'calories' => 80,
            'difficulty' => 'beginner',
            'date' => '2025-11-17',
            'notes' => 'Good warm-up routine.',
        ]); 

        Workout::create([
            'title' => 'Agility Ladder Drills',
            'type' => 'balance',
            'duration' => 25,
            'calories' => 130,
            'difficulty' => 'intermediate',
            'date' => '2025-11-18',
            'notes' => 'Improved footwork and coordination.',
        ]);

        Workout::create([
            'title' => 'Stair Climbing',
            'type' => 'cardio',
            'duration' => 30,
            'calories' => 320,
            'difficulty' => 'advanced',
            'date' => '2025-11-19',
            'notes' => 'Intense lower body workout.',
        ]);

        Workout::create([
            'title' => 'Medicine Ball Workout',
            'type' => 'strength',
            'duration' => 40,
            'calories' => 360,
            'difficulty' => 'intermediate',
            'date' => '2025-11-20',
            'notes' => 'Explosive movements with medicine ball.',
        ]);

        Workout::create([
            'title' => 'Sun Salutations',
            'type' => 'flexibility',
            'duration' => 30,
            'calories' => 150,
            'difficulty' => 'beginner',
            'date' => '2025-11-21',
            'notes' => 'Energizing yoga flow.',
        ]);

        Workout::create([
            'title' => 'Single-Leg Balance Exercises',
            'type' => 'balance',
            'duration' => 20,
            'calories' => 100,
            'difficulty' => 'intermediate',
            'date' => '2025-11-22',
            'notes' => 'Focused on improving single-leg stability.',
        ]);

        Workout::create([
            'title' => 'Mountain Biking',
            'type' => 'cardio',
            'duration' => 60,
            'calories' => 600,
            'difficulty' => 'advanced',
            'date' => '2025-11-23',
            'notes' => 'Challenging trails with steep climbs.',
        ]); 

        Workout::create([
            'title' => 'Powerlifting Session',
            'type' => 'strength',
            'duration' => 70,
            'calories' => 500,
            'difficulty' => 'advanced',
            'date' => '2025-11-24',
            'notes' => 'Focused on squat, bench press, and deadlift.',
        ]);

        Workout::create([
            'title' => 'Active Recovery Stretching',
            'type' => 'flexibility',
            'duration' => 25,
            'calories' => 90,
            'difficulty' => 'beginner',
            'date' => '2025-11-25',
            'notes' => 'Light stretching to aid recovery.',
        ]); 

        Workout::create([
            'title' => 'Yoga Balance Poses',
            'type' => 'balance',
            'duration' => 40,
            'calories' => 180,
            'difficulty' => 'intermediate',
            'date' => '2025-11-26',
            'notes' => 'Challenging balance-focused yoga session.',
        ]);

        Workout::create([
            'title' => 'Tabata Workout',
            'type' => 'cardio',
            'duration' => 20,
            'calories' => 300,
            'difficulty' => 'advanced',
            'date' => '2025-11-27',
            'notes' => 'High-intensity interval training.',
        ]); 

        Workout::create([
            'title' => 'Resistance Band Training',
            'type' => 'strength',
            'duration' => 35,
            'calories' => 280,
            'difficulty' => 'intermediate',
            'date' => '2025-11-28',
            'notes' => 'Full-body workout using resistance bands.',
        ]); 

        Workout::create([
            'title' => 'Seated Forward Bend Stretch',
            'type' => 'flexibility',
            'duration' => 15,
            'calories' => 50,
            'difficulty' => 'beginner',
            'date' => '2025-11-29',
            'notes' => 'Deep stretch for hamstrings and lower back.',
        ]);

        Workout::create([
            'title' => 'Heel-to-Toe Walk',
            'type' => 'balance',
            'duration' => 20,
            'calories' => 90,
            'difficulty' => 'intermediate',
            'date' => '2025-11-30',
            'notes' => 'Improved balance and coordination.',
        ]);

        Workout::create([
            'title' => 'Elliptical Trainer',
            'type' => 'cardio',
            'duration' => 45,
            'calories' => 400,
            'difficulty' => 'advanced',
            'date' => '2025-12-01',
            'notes' => 'Low-impact cardio workout.',
        ]);

        Workout::create([
            'title' => 'Bulgarian Split Squats',
            'type' => 'strength',
            'duration' => 40,
            'calories' => 350,
            'difficulty' => 'intermediate',
            'date' => '2025-12-02',
            'notes' => 'Focused on unilateral leg strength.',
        ]);

        Workout::create([
            'title' => 'Hip Flexor Stretch',
            'type' => 'flexibility',
            'duration' => 20,
            'calories' => 70,
            'difficulty' => 'beginner',
            'date' => '2025-12-03',
            'notes' => 'Relieved tightness in hip flexors.',
        ]); 

        Workout::create([
            'title' => 'Tightrope Walk',
            'type' => 'balance',
            'duration' => 25,
            'calories' => 120,
            'difficulty' => 'intermediate',
            'date' => '2025-12-04',
            'notes' => 'Challenging balance exercise.',
        ]);

        Workout::create([
            'title' => 'Jump Rope Session',
            'type' => 'cardio',
            'duration' => 30,
            'calories' => 350,
            'difficulty' => 'advanced',
            'date' => '2025-12-05',
            'notes' => 'High-intensity cardio workout.',
        ]);

        Workout::create([
            'title' => 'Pull-Up Training',
            'type' => 'strength',
            'duration' => 35,
            'calories' => 300,
            'difficulty' => 'intermediate',
            'date' => '2025-12-06',
            'notes' => 'Focused on upper body strength.',
        ]); 

        Workout::create([
            'title' => 'Cat-Cow Stretch',
            'type' => 'flexibility',
            'duration' => 15,
            'calories' => 60,
            'difficulty' => 'beginner',
            'date' => '2025-12-07',
            'notes' => 'Gentle stretch for spine mobility.',
        ]); 

        Workout::create([
            'title' => 'Yoga Tree Pose',
            'type' => 'balance',
            'duration' => 20,
            'calories' => 80,
            'difficulty' => 'intermediate',
            'date' => '2025-12-08',
            'notes' => 'Improved focus and stability.',
        ]);

        Workout::create([
            'title' => 'Treadmill Incline Walk',
            'type' => 'cardio',
            'duration' => 40,
            'calories' => 380,
            'difficulty' => 'advanced',
            'date' => '2025-12-09',
            'notes' => 'Challenging uphill walk.',
        ]);

        Workout::create([
            'title' => 'Overhead Press',
            'type' => 'strength',
            'duration' => 30,
            'calories' => 270,
            'difficulty' => 'intermediate',
            'date' => '2025-12-10',
            'notes' => 'Focused on shoulder strength.',
        ]);

        Workout::create([
            'title' => 'Seated Spinal Twist',
            'type' => 'flexibility',
            'duration' => 15,
            'calories' => 50,
            'difficulty' => 'beginner',
            'date' => '2025-12-11',
            'notes' => 'Improved spinal mobility.',
        ]);

        Workout::create([
            'title' => 'Single-Leg Deadlifts',
            'type' => 'balance',
            'duration' => 25,
            'calories' => 130,
            'difficulty' => 'intermediate',
            'date' => '2025-12-12',
            'notes' => 'Challenging balance and strength exercise.',
        ]);

        Workout::create([
            'title' => 'Spin Class',
            'type' => 'cardio',
            'duration' => 50,
            'calories' => 500,
            'difficulty' => 'advanced',
            'date' => '2025-12-13',
            'notes' => 'High-energy cycling workout.',
        ]);

        Workout::create([
            'title' => 'Bench Press',
            'type' => 'strength',
            'duration' => 40,
            'calories' => 320,
            'difficulty' => 'intermediate',
            'date' => '2025-12-14',
            'notes' => 'Focused on chest strength.',
        ]);

        Workout::create([
            'title' => 'Downward Dog Stretch',
            'type' => 'flexibility',
            'duration' => 20,
            'calories' => 70,
            'difficulty' => 'beginner',
            'date' => '2025-12-15',
            'notes' => 'Great stretch for hamstrings and calves.',
        ]);

        Workout::create([
            'title' => 'Bosu Ball Balance',
            'type' => 'balance',
            'duration' => 30,
            'calories' => 150,
            'difficulty' => 'intermediate',
            'date' => '2025-12-16',
            'notes' => 'Improved core stability and balance.',
        ]);

        Workout::create([
            'title' => 'HIIT Cycling',
            'type' => 'cardio',
            'duration' => 25,
            'calories' => 320,
            'difficulty' => 'advanced',
            'date' => '2025-12-17',
            'notes' => 'Intense cycling intervals.',
        ]);
    }
}
