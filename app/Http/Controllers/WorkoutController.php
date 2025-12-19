<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Workout;
use App\Http\Requests\StoreWorkoutRequest;
use App\Http\Requests\UpdateWorkoutRequest;

/**
 * WorkoutController - Demonstrates Fat Models, Skinny Controllers pattern
 * Query filtering logic moved to Model scopes for reusability
 * 
 * @see https://laravel.com/docs/11.x/eloquent#query-scopes
 */
class WorkoutController extends Controller
{
    /**
     * Display workouts with optional search and pagination
     * 
     * Uses Model scopes: forUser(), difficulty(), search()
     */
  public function index(Request $request)
{
    $search = $request->input('search');
    $perPage = 4; // 4 items per column
    
    if ($search) {
        // WITH SEARCH: Paginate each difficulty separately (same as non-search)
        $beginnerWorkouts = Workout::forUser(auth()->id())
            ->search($search)
            ->difficulty('beginner')
            ->paginate($perPage)
            ->withQueryString();

        $intermediateWorkouts = Workout::forUser(auth()->id())
            ->search($search)
            ->difficulty('intermediate')
            ->paginate($perPage)
            ->withQueryString();

        $advancedWorkouts = Workout::forUser(auth()->id())
            ->search($search)
            ->difficulty('advanced')
            ->paginate($perPage)
            ->withQueryString();
        
        // Get total count for display
        $totalCount = Workout::forUser(auth()->id())->search($search)->count();
        $workouts = (object)['total' => $totalCount, 'count' => $beginnerWorkouts->count() + $intermediateWorkouts->count() + $advancedWorkouts->count()];
        
    } else {
        // WITHOUT SEARCH: Same logic
        $beginnerWorkouts = Workout::forUser(auth()->id())
            ->difficulty('beginner')
            ->paginate($perPage)
            ->withQueryString();

        $intermediateWorkouts = Workout::forUser(auth()->id())
            ->difficulty('intermediate')
            ->paginate($perPage)
            ->withQueryString();

        $advancedWorkouts = Workout::forUser(auth()->id())
            ->difficulty('advanced')
            ->paginate($perPage)
            ->withQueryString();
        
        $workouts = (object)['total' => 0, 'count' => 0];
    }

    return view('workouts.index', [
        'workouts' => $workouts,
        'beginnerWorkouts' => $beginnerWorkouts,
        'intermediateWorkouts' => $intermediateWorkouts,
        'advancedWorkouts' => $advancedWorkouts,
        'search' => $search
    ]);
}

    public function create()
    {
        return view('workouts.create');
    }

    public function about()
    {
        return view('workouts.about');
    }

    public function store(StoreWorkoutRequest $request)
    {
        auth()->user()->workouts()->create($request->validated());
        
        return redirect()->route('workouts.index')
            ->with('success', 'Workout created successfully.');
    }

    public function show(Workout $workout)
    {
        if ($workout->user_id !== auth()->id()) {
            abort(403, 'This workout does not belong to you.');
        }

        $exercises = $workout->exercises()->paginate(3);
        
        return view('workouts.show', compact('workout', 'exercises'));
    }

    public function edit(Workout $workout)
    {
        if ($workout->user_id !== auth()->id()) {
            abort(403, 'This workout does not belong to you.');
        }
        
        return view('workouts.edit', compact('workout'));
    }

    public function update(UpdateWorkoutRequest $request, Workout $workout)
    {
        if ($workout->user_id !== auth()->id()) {
            abort(403, 'This workout does not belong to you.');
        }
        
        $workout->update($request->validated());

        return redirect()->route('workouts.show', $workout->id)
            ->with('success', 'Workout updated successfully.');
    }

    public function destroy(Workout $workout)
    {
        if ($workout->user_id !== auth()->id()) {
            abort(403, 'This workout does not belong to you.');
        }
        
        $workout->delete();

        return redirect()->route('workouts.index')
            ->with('success', 'Workout deleted successfully.');
    }
}
