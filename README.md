# Student name and ID
Ainhoa Itza Casero, U2571108

## Workout Tracker Laravel App

This is a simple web application built with Laravel 11 and requires PHP 8.2 or higher.
It allows users to track their workouts, including type, duration, calories difficulty, and notes.

## Scenario

The application is designed for people who want to record, monitor, and manage their daily workouts efficiently.
Users can create, update, and delete workouts, track their progress over time, and easily search or filter workouts by title, type, or difficulty level.
This helps users plan training routines and gain insights into their performance trends.

## MVC Design Pattern

The app strictly follows the Model-View-Controller (MVC) architectural pattern.
This pattern ensures clean separation of concern, making the codebase maintainable, scalable and testable.

-   **Models**: The 'Workout' model represents the workout data stored in the database.
-   **Views**: Blade templates in 'resources/views' show the HTML pages.
-   **Controllers**: The 'WorkoutController' handles user actions between models and views.

### Models - Advanced Eloquent Features

The `Workout` model demonstrates use of Laravel's Eloquent ORM features, including mass assignment protection, attribute casting and custom methods:

```php
protected $fillable = [
        'title',
        'type',
        'duration',
        'calories',
        'difficulty',
        'date',
        'notes'
    ];
protected $casts = [
        'date' => 'date',
        'duration' => 'integer',
        'calories' => 'integer'
    ];
public function getDifficultyBadge()
    {
        return match ($this->difficulty) {
            'beginner' => 'badge-green',
            'intermediate' => 'badge-yellow',
            'advanced' => 'badge-red',
            default => 'badge-gray'
        };
    }
```

`$fillable` array prevents mass assignment,`$casts` ensures type conversion, and `getDifficultyBadge()` returns CSS classes.
Documentation followed: [Eloquent ORM](https://laravel.com/docs/11.x/eloquent)

### View - Blade Templates

This view showcases Blade's power: it uses the `<x-layout>` **Blade Component** for reusable layouts. Blade directives and components ensure secure, dynamic rendering and integration with model methods.
Documentation followed: [Blade Templates](https://laravel.com/docs/11.x/blade)

The `index.blade.php` view uses Blade templating with components and directives for dynamic rendering:

```blade
<x-layout title="List the workouts">
@if($search)
    <h2>Search results for "{{ $search }}" ({{ $workouts->total() }})</h2>

    @if($workouts->count() > 0)
    <div class="workout-list">
        @foreach ($workouts as $workout)
        <p>
            <a href="{{ route('workouts.show', $workout->id) }}">
                {{ $workout->title }}
            </a>
            <span class="{{ $workout->getDifficultyBadge() }}">
                {{ ucfirst($workout->difficulty) }}
            </span>
        </p>
        @endforeach
    </div>

    <div class="pagination-container">
        {{ $workouts->links('pagination::bootstrap-4') }}
    </div>
    @else
    <p>No workouts found matching your search criteria: "{{$search}}"</p>
    @endif
    @else
    <!-- Three column layout for difficulty categories -->
        <div class="difficulty-columns">
            @foreach($beginnerWorkouts as $workout)
                <!-- Workout display -->
            @endforeach
        </div>
    @endif
</x-layout>
```

### Controller Layer

The controller coordinates between models and views, implementing complete `CRUD` operations:
Documentation followed: [Controllers](https://laravel.com/docs/11.x/controllers)

```php
public function index(Request $request) /*Read with search & pagination*/
public function store(Request $request) /*Create with validation*/
public function update(Request $request, Workout $workout) /*Update*/
public function destroy(Workout $workout) /*Delete*/
```
Also, the application uses Laravel's Route Model Binding to automatically inject `Workout` models into controller methods based on route parameters. This eliminates the need to manually retrieve records by ID, ensuring cleaner and more readable code.

```php
public function show(Workout $workout)
    {
        return view('workouts.show', compact('workout'));
    }

    public function edit(Workout $workout)
    {
        return view('workouts.edit', compact('workout'));
    }
```

## Core Requirements Implementation

### Migrations and Seeders

Anonymous migration classes define the database schema according to (link) :
Documentation followed: [Migrations](https://laravel.com/docs/11.x/migrations)

```php
/*Migration*/
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('workouts', function (Blueprint $table) {
            $table->id();
            $table->string('title',100);
            $table->enum('type', ['cardio', 'strength', 'flexibility', 'balance']);
            $table->unsignedInteger('duration');
            $table->unsignedInteger('calories')->nullable();
            $table->enum('difficulty', ['beginner', 'intermediate', 'advanced']);
            $table->date('date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
}

/*Seeder*/

class WorkoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*Using Eloquent model for automatic created_at and updated_at*/
        /*https://laravel.com/docs/11.x/eloquent#inserts. Inserting and Updating Models" → "Inserts"*/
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
    }
}
```

Seeders provide sample workouts to quickly populate the database for testing and marking purposes.

### Laravel Core Components - Routes

**Routes**: Resource routing creates all RESTful endpoints automatically with one line:

```php
Route::resource('workouts', WorkoutController::class);
```
Laravel automatically resolves the `$workout` instance based on the `{$workout}` parameter in the URL using Route Model Binding, eliminating the need to manually retrieve models by ID. 
Documentation: [Route Model Binding](https://laravel.com/docs/11.x/routing#route-model-binding)

### CSS and Navigation

The application features responsive design optimized for 1366x768 resolution, persistent navigation bar, color-coded difficulty badges for visual clarity, and clear user feedback through success messages. The three-column layout organizes workouts by difficulty, providing intuitive navigation.

```php
body {
    background-color: #f5f5f5;
    font-family: Arial, Helvetica, sans-serif;
    margin: 0;
    padding: 0;
}

/* Navigation header - Dark blue */
nav {
    background-color: #1a4d7a;
    padding: 15px 30px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    margin-bottom: 50px;
}

@media (min-width: 1366px) and (max-width: 1366px) and (min-height: 768px) and (max-height: 768px) {
    main {
        max-width: 1250px; 
        padding: 40px;
    }
    
    form {
        gap: 25px;
    }
    
    button, .actions button {
        min-width: 170px;
        font-size: 16px;
    }
}
```

## Advanced Features Implementation

### Search Functionality

Advanced search with multiple field filtering and result counting:

```php
if ($search) {
    $query->where(function ($q) use ($search) {
        $q->where('title', 'LIKE', "%{$search}%")
          ->orWhere('type', 'LIKE', "%{$search}%")
          ->orWhere('difficulty', 'LIKE', "%{$search}%");
    });
}
```

The view displays total results dynamically using `$workouts->total()`.

### Multiple Independent Pagination

Pagination system with state preservation using `withQueryString()`, which maintains all URL parameters (especially search terms) across page navigation, ensuring users don't lose their search context:
Documentation followed: [Pagination](https://laravel.com/docs/11.x/pagination)

```php
 $beginnerWorkouts = Workout::where('difficulty', 'beginner')
    ->paginate(4)->withQueryString();

$intermediateWorkouts = Workout::where('difficulty', 'intermediate')
    ->paginate(4)->withQueryString();

$advancedWorkouts = Workout::where('difficulty', 'advanced')
    ->paginate(4)->withQueryString();
```

### Laravel Validation

Comprehensive server-side validation before database operations, with form persistence using `old()` helper.
Error messages are displayed inline using Blade's `@error` directive, and form inputs retain their values via the `old()` helper, ensuring a smooth user experience when validation fails.
Documentation followed: [Validation](https://laravel.com/docs/11.x/validation)

```php
   $validated = $request->validate([
            'title' => 'required|string|max:100',
            'type' => 'required|in:cardio,strength,flexibility,balance',
            'duration' => 'required|integer|min:1',
            'calories' => 'nullable|integer|min:0',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);
    Workout::create($validated); //Mass assignment with validated date
```

## Conclusion

This workout tracker demonstrates core Laravel practices, including MVC structure, Eloquent ORM, Blade templating, RESTful routes, server-side validation, search functionality, and pagination. The application allows users to efficiently record and manage workouts, supporting filtering by type, difficulty, or title.

The README clearly introduces the scenario and explains how the MVC design pattern is applied: models manage the data, views render the user interface, and controllers coordinate interactions between them. For instance, the Workout model uses mass assignment protection and attribute casting, while the controller leverages Route Model Binding to streamline CRUD operations. The Blade views employ reusable components, dynamic conditional logic, and secure output rendering.

    - Elements of good practice were implemented throughout the application:

    - Separation of concerns via MVC architecture.

    - Readable and maintainable code through Route Model Binding and Eloquent ORM features.

    - Secure and user-friendly forms with validation, old() input persistence, and inline error messages.

    - Scalable and testable architecture, including migrations, seeders, and reusable components.

    - Responsive and intuitive UI with visual cues for difficulty levels, a consistent navigation bar, and clear user feedback.

Overall, this project adheres to official Laravel documentation, applies best practices in PHP and Laravel development, and provides a well-structured, intuitive interface for managing workouts.
