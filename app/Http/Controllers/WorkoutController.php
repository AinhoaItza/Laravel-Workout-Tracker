<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Workout;


/**
 * 1. compact():Php funtion that converts variable names into an associative array to pass to a view.
 * 2. Route Model Binding: Laravel automatically injects the model based on the route parameter. if the model is not found, it returns a 404 error.
 */

class WorkoutController extends Controller
{
    //Display a list of workouts, with opcional search and pagination
    public function index(Request $request)
    {
        
        $search = $request->input('search'); //optiene el search query and page from url
        $perPage = 6; //How many items per page
        $query = Workout::query();  //build the query

        // If there's a search term, filter results with proper grouping to avoid conflicts with other queries
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('type', 'LIKE', "%{$search}%")
                    ->orWhere('difficulty', 'LIKE', "%{$search}%");
            });
        }

        // Get workouts with pagination (10 per page)
        // Laravels pagination handles the page parameter automatically - from official documentation
        $workouts = $query->paginate($perPage)->withQueryString();

        // Get workouts grouped by difficulty for columns
        // Multiple paginator instances - from oficial documentation

        $beginnerWorkouts = Workout::where('difficulty', 'beginner')
            ->paginate(4)->withQueryString();

        $intermediateWorkouts = Workout::where('difficulty', 'intermediate')
            ->paginate(4)->withQueryString();

        $advancedWorkouts = Workout::where('difficulty', 'advanced')
            ->paginate(4)->withQueryString();

        return view('workouts.index', [
            'workouts' => $workouts,
            'beginnerWorkouts' => $beginnerWorkouts,
            'intermediateWorkouts' => $intermediateWorkouts,
            'advancedWorkouts' => $advancedWorkouts,
            'search' => $search
        ]);
    }

    //Show the form for creating a new workout
    public function create()
    {
        return view('workouts.create');
    }

    //About page
    public function about()
    {
        return view('workouts.about');
    }

    //Store a newly created workout in storage
    public function store(Request $request)
    {
        //Laravel validation (Not html)
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'type' => 'required|in:cardio,strength,flexibility,balance',
            'duration' => 'required|integer|min:1',
            'calories' => 'nullable|integer|min:0',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        
        Workout::create($validated);
        return redirect()->route('workouts.index')
            ->with('success', 'Workout created successfully.');
    }

    public function show(Workout $workout)
    {
        return view('workouts.show', compact('workout'));
    }

    public function edit(Workout $workout)
    {
        return view('workouts.edit', compact('workout'));
    }

    public function update(Request $request, Workout $workout)
    {
        //Laravel validation (Not html)
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'type' => 'required|in:cardio,strength,flexibility,balance',
            'duration' => 'required|integer|min:1',
            'calories' => 'nullable|integer|min:0',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $workout->update($validated);

        return redirect()->route('workouts.show', $workout->id)
            ->with('success', 'Workout updated successfully.');
    }

    /**Delete a workout*/
    public function destroy(Workout $workout)
    {
       
        $workout->delete();

        return redirect()->route('workouts.index')
            ->with('success', 'Workout deleted successfully.');
    }
}
