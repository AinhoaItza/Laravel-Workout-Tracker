<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ExerciseController;

//Public welcome page (no login required)
Route::get('/', function () {
    return view('welcome');
})->name('welcome'); 

// Authentication routes (login/logout)
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');  
Route::post('/register', [AuthController::class, 'register']);           

// Profile routes
Route::get('/profile', [ProfileController::class, 'edit'])->middleware('auth')->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->middleware('auth')->name('profile.update');

// Exercise routes (nested under workouts)
// Note: I chose to apply middleware individually rather than using Route::middleware()->group()
// to maintain consistency with the rest of the routes in this file and for explicit clarity.
// Both approaches are valid in Laravel 11, but individual middleware application makes each
// route's requirements more visible and easier to modify independently.
Route::get('/workouts/{workout}/exercises/create', [ExerciseController::class, 'create'])->middleware('auth')->name('exercises.create');
Route::post('/workouts/{workout}/exercises', [ExerciseController::class, 'store'])->middleware('auth')->name('exercises.store');
Route::get('/workouts/{workout}/exercises/{exercise}/edit', [ExerciseController::class, 'edit'])->middleware('auth')->name('exercises.edit');
Route::patch('/workouts/{workout}/exercises/{exercise}', [ExerciseController::class, 'update'])->middleware('auth')->name('exercises.update');
Route::delete('/workouts/{workout}/exercises/{exercise}', [ExerciseController::class, 'destroy'])->middleware('auth')->name('exercises.destroy');

// Protected routes (require authentication)
// Custom route - must be defined BEFORE resource (as per Laravel documentation)
Route::get('/workouts/about', [WorkoutController::class, 'about'])->middleware('auth');

// Resource route - generates 7 RESTful routes automatically
// All routes require authentication via middleware
Route::resource('workouts', WorkoutController::class)->middleware('auth');

// I followed the official Laravel documentation for Resource Controllers. 
// According to the docs, Route::resource() automatically generates all 7 RESTful CRUD routes. 
// I also followed the guidance about defining custom routes before the resource route to prevent routing conflicts.
// Added middleware('auth') to protect all workout routes - only authenticated users can access them.