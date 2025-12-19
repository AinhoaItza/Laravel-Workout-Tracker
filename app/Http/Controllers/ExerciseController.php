<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\Workout;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    /**
     * Show form to add exercise to workout
     */
    public function create(Workout $workout)
    {
        // Check ownership
        if ($workout->user_id !== auth()->id()) {
            abort(403);
        }
        
        return view('exercises.create', compact('workout'));
    }

    /**
     * Store new exercise
     */
    public function store(Request $request, Workout $workout)
    {
        // Check ownership
        if ($workout->user_id !== auth()->id()) {
            abort(403);
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sets' => 'required|integer|min:1|max:100',
            'reps' => 'required|integer|min:1|max:1000',
            'duration' => 'required|integer|min:1',
            'notes' => 'required|string|max:1000',
        ]);
        
        $workout->exercises()->create($validated);
        
        return redirect()->route('workouts.show', $workout)
            ->with('success', 'Exercise added successfully!');
    }

    /**
     * Show form to edit exercise
     */
    public function edit(Workout $workout, Exercise $exercise)
    {
        // Check ownership
        if ($workout->user_id !== auth()->id() || $exercise->workout_id !== $workout->id) {
            abort(403);
        }
        
        return view('exercises.edit', compact('workout', 'exercise'));
    }

    /**
     * Update exercise
     */
    public function update(Request $request, Workout $workout, Exercise $exercise)
    {
        // Check ownership
        if ($workout->user_id !== auth()->id() || $exercise->workout_id !== $workout->id) {
            abort(403);
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sets' => 'required|integer|min:1|max:100',
            'reps' => 'required|integer|min:1|max:1000',
            'duration' => 'required|integer|min:1',
            'notes' => 'required|string|max:1000',
        ]);
        
        $exercise->update($validated);
        
        return redirect()->route('workouts.show', $workout)
            ->with('success', 'Exercise updated successfully!');
    }

    /**
     * Delete exercise
     */
    public function destroy(Workout $workout, Exercise $exercise)
    {
        // Check ownership
        if ($workout->user_id !== auth()->id() || $exercise->workout_id !== $workout->id) {
            abort(403);
        }
        
        $exercise->delete();
        
        return redirect()->route('workouts.show', $workout)
            ->with('success', 'Exercise deleted successfully!');
    }
}