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
        {{ $workouts->links('pagination.pagCustom') }}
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
public function store(StoreWorkoutRequest $request) /*Create with validation*/
public function update(UpdateWorkoutRequest $request, Workout $workout) /*Update*/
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

        // Generate additional random workouts using factory
        // Documentation: https://laravel.com/docs/11.x/eloquent-factories
        Workout::factory()->count(50)->create();
    }
}
```

Seeders provide sample workouts combining manual examples with factory-generated data for testing purposes.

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
### Custom Pagination View

To ensure the pagination styling matches the application's custom CSS and follows with the assignment requirements (no CSS frameworks), a custom pagination view was created in `resources/views/pagination/pagCustom.blade.php`.

```blade
@if ($paginator->hasPages())
    <nav>  
        <ul class="pagination">
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">&lsaquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo;</a>
                </li>
            @endif
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled">
                        <span class="page-link">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">&rsaquo;</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">&rsaquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
```
The pagination uses semantic HTML classes names that are styled entirely with custom CSS written from scratch (no Bootstrap or Tailwind framework dependencies). This approach provides full control over the pagination appearance while maintaining compatibility with Laravel's pagination methods like `hasPages()`, `currentPage()`, and `nextPageUrl()`.

```blade
{{ $workouts->links('pagination.pagCustom') }}
```

The pagination structure follows Laravel's official implementation found in the framework's source code:
- [Laravel Pagination Component - GitHub](https://github.com/illuminate/pagination/blob/master/resources/views/bootstrap-4.blade.php)
- [Laravel Pagination Documentation](https://laravel.com/docs/11.x/pagination#customizing-the-pagination-view)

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

### Form Request Classes

To maintain cleaner and more organized code, validation logic was encapsulated in dedicated Form Request classes rather than directly in the controller. This separation of concerns follows Laravel best practices and improves code maintainability.

Two Form Request classes were created to handle validation:
```php
class StoreWorkoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:100',
            'type' => 'required|in:cardio,strength,flexibility,balance',
            // ... additional validation rules
        ];
    }
}
```

These Form Requests are then type-hinted in the controller, automatically validating incoming data before the controller logic executes:
```php
public function store(StoreWorkoutRequest $request)
{
    Workout::create($request->validated());
    return redirect()->route('workouts.index');
}
```

This approach offers several advantages: the controller remains focused on business logic rather than validation details, validation rules become reusable across multiple methods, and testing becomes simpler as validation logic is isolated.

Documentation followed: [Form Request Validation](https://laravel.com/docs/11.x/validation#form-request-validation)

### Factories

To efficiently populate the database with varied test data, a `WorkoutFactory` was implemented using Laravel's factory system. The factory uses Faker to generate realistic workout data:
```php
public function definition(): array
{
    return [
        'title' => fake()->words(3, true),
        'type' => fake()->randomElement(['cardio', 'strength', 'flexibility', 'balance']),
        'duration' => fake()->numberBetween(10, 120),
        'calories' => fake()->numberBetween(50, 1000),
        'difficulty' => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
        'date' => fake()->dateTimeBetween('-1 year', 'now'),
        'notes' => fake()->sentence(),
    ];
}
```

The seeder combines specific example workouts with factory-generated data, providing both predictable test cases and diverse pagination data.

Documentation followed: [Eloquent Factories](https://laravel.com/docs/11.x/eloquent-factories)

## Conclusion

This workout tracker demonstrates core Laravel practices, including MVC structure, Eloquent ORM, Blade templating, RESTful routes, server-side validation, search functionality, and pagination. The application allows users to efficiently record and manage workouts, supporting filtering by type, difficulty, or title.

The README clearly introduces the scenario and explains how the MVC design pattern is applied: models manage the data, views render the user interface, and controllers coordinate interactions between them. For instance, the Workout model uses mass assignment protection and attribute casting, while the controller leverages Route Model Binding to streamline CRUD operations. The Blade views employ reusable components, dynamic conditional logic, and secure output rendering.

Elements of good practice were implemented throughout the application:

    - Separation of concerns via MVC architecture.

    - Readable and maintainable code through Route Model Binding and Eloquent ORM features.

    - Secure and user-friendly forms with validation, old() input persistence, and inline error messages.

    - Scalable and testable architecture, including migrations, seeders, and reusable components.

    - Responsive and intuitive UI with visual cues for difficulty levels, a consistent navigation bar, and clear user feedback.

Overall, this project adheres to official Laravel documentation, applies best practices in PHP and Laravel development, and provides a well-structured, intuitive interface for managing workouts.
