<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkoutController;

//Redirect root to workouts index
Route::get('/', function (){
    return redirect()->route('workouts.index');
});

// Custom route - must be defined BEFORE resource (as per Laravel documentation)
Route::get('/workouts/about', [WorkoutController::class, 'about']);

// Resource route - generates 7 RESTful routes automatically
Route::resource('workouts', WorkoutController::class);

//I followed the official Laravel documentation for Resource Controllers. 
//According to the docs, Route::resource() automatically generates all 7 RESTful CRUD routes. 
//I also followed the guidance about defining custom routes before the resource route to prevent routing conflicts."
