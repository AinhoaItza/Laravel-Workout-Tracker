# Workout Tracker Laravel App
## Student name and ID 
Ainhoa Itza Casero, U2571108

## Scenario

The Workout Tracker is a Laravel 11 application designed for users to efficiently record, monitor, and manage their daily workouts. It supports full CRUD operations, allowing users to track progress and gain insights by filtering workouts by title, type, or difficulty.

## MVC Design Pattern

The application strictly adheres to the Model-View-Controller (MVC) architectural pattern, ensuring clean separation of concerns and a maintainable, scalable codebase.

-   **Models**: The 'Workout' model represents the workout data stored in the database.
-   **Views**: Blade templates in 'resources/views' show the HTML pages.
-   **Controllers**: The 'WorkoutController' handles user actions between models and views.

### Models - Advanced Eloquent Features

The *Workout* Model uses advanced Eloquent features to manage database interactions. It implements mass assignment protection via the `$fillable` array, enforces data types with attribute casting (`$casts`), and includes custom methods like getDifficultyBadge() for view integration.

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

Documentation followed: [Eloquent ORM](https://laravel.com/docs/11.x/eloquent)

### View - Blade Templates

This view showcases Blade's power: it uses the `<x-layout>` **Blade Component** for reusable layouts. Blade directives and components ensure secure, dynamic rendering and integration with model methods.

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
public function store(StoreWorkoutRequest $request) /*Create with Form Request validation*/
public function update(UpdateWorkoutRequest $request, Workout $workout) /*Update with Form Request*/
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

Database setup uses anonymous Migrations to define the schema (including an enum for type and difficulty). Seeders combine specific examples with Factories (Workout::factory()->count(50)->create()) to efficiently populate the database with diverse test data, crucial for demonstrating pagination.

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
        // Specific example workouts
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

        // Generate additional workouts using factory
        Workout::factory()->count(50)->create();
    }
}

```

### Laravel Core Components - Routes

**Routes**: Resource routing creates all RESTful endpoints automatically with one line:

```php
Route::resource('workouts', WorkoutController::class);
```

Laravel automatically resolves the `$workout` instance based on the `{$workout}` parameter in the URL using Route Model Binding, eliminating the need to manually retrieve models by ID.
Documentation: [Route Model Binding](https://laravel.com/docs/11.x/routing#route-model-binding)

### CSS and Navigation

The application features a responsive design optimized for 1366x768, using custom CSS (no frameworks). Key design elements include a persistent navigation bar and color-coded difficulty badges for quick visual feedback.
```css
body {
    background-color: #f5f5f5;
    font-family: Arial, Helvetica, sans-serif;
    margin: 0;
    padding: 0;
}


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

### Multiple Independent Pagination

Pagination system with state preservation using `withQueryString()`, which maintains all URL parameters (especially search terms) across page navigation, ensuring users don't lose their search context.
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

A custom pagination view (pagination.pagCustom) was created to ensure the styling matches the custom CSS and assignment requirements (no frameworks), utilizing the structure provided by Laravel's internal paginator.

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
The pagination uses custom CSS (no Bootstrap or Tailwind) while maintaining compatibility with Laravel's pagination methods.

```blade
{{ $workouts->links('pagination.pagCustom') }}
```

The pagination structure follows Laravel's official implementation:
- [Laravel Pagination Component - GitHub](https://github.com/illuminate/pagination/blob/master/resources/views/bootstrap-4.blade.php)

### Laravel Validation

Server-side validation is comprehensive, ensuring data integrity before database operations. Validation errors are displayed inline via Blade's @error directive, and form persistence is maintained using the old() helper for a smoother user experience.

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
Workout::create($validated);
```

### Form Request Classes

To maintain cleaner and more organized code, validation logic was encapsulated in dedicated Form Request classes, rather than being directly implemented in the controller. This separation of concerns adheres to Laravel's best practices and enhances code maintainability.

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
            'type' => 'required|in: cardio, strength, flexibility, balance',
            // additional validation rules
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


## Conclusion

This workout tracker successfully demonstrates core Laravel 11 practices, including a clean MVC structure, Eloquent ORM, and RESTful routing. The entire development followed the official Laravel documentation. The implementation incorporates key good practices: Form Request classes for decoupled validation, Route Model Binding for cleaner controllers, Blade Components for layout reusability, Factories for robust test data, and a custom, accessible Pagination system. The application meets all core and advanced requirements while adhering strictly to the no-framework/no-JavaScript constraints.
