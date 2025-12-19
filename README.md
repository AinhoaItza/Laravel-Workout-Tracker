# Workout Tracker - Assignment 2

**Student:** Ainhoa Itza Casero
**Student ID:** U2571108

## Installation

**Prerequisites:** PHP 8.2+, Composer, Node.js, MySQL
```bash
git clone https://github.com/AinhoaItzaCasero/assignment2.git
cd assignment2
composer install
```

**Installing Tailwind CSS:**

Tailwind CSS was installed following the module practical using the Tailwind CLI:
```bash
npm install

# Compile Tailwind CSS
npx @tailwindcss/cli -i ./resources/css/app.css -o ./public/css/style.css --watch
```

**Application Setup:**
```bash
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The application can be accessed at `http://localhost:8000`. Test credentials are available on the login page or in `database/seeders/UserSeeder.php`.


## Additional Features (Assignment 2)

### 1. Authentication & Row-Level Security

**What It Is**

The application uses Laravel's built-in authentication system via the `Auth` facade with session-based credential management. Row-level security is implemented so that each authenticated user can only access their own workout data, enforced through filtering by `user_id`.

**Why This Approach**

The module practicals demonstrated role-based access control (RBAC) for shared resources, where all users interacted with the same dataset. This workout tracker represents a different use case: workouts are private and should never be accessible across users. In this context, ownership-based data isolation is simpler and more appropriate than implementing roles or permission hierarchies.

Row-level security ensures that every query is constrained to the currently authenticated user, avoiding unnecessary complexity while providing strong data isolation.

**Implementation**

Authentication is handled using Laravel's session-based login mechanism:
```php
// AuthController.php
public function login(Request $request)
{
    $userDetails = [
        'email' => $request->email,
        'password' => $request->password
    ];

    if (Auth::attempt($userDetails)) {
        $request->session()->regenerate();
        return redirect('/workouts');
    }
    
    return back()->with('error', 'Invalid email or password');
}
```

Row-level security is implemented using a query scope:
```php
// Workout model
public function scopeForUser(Builder $query, int $userId): Builder
{
    return $query->where('user_id', $userId);
}

// Controller usage
$workouts = Workout::forUser(auth()->id())->get();
```

Security is enforced at three layers:
```php
// Layer 1: Middleware (applied to resource routes)
Route::resource('workouts', WorkoutController::class)->middleware('auth');

// Layer 2: Query scope (automatic filtering)
Workout::forUser(auth()->id())->difficulty('beginner')->get();

// Layer 3: Ownership verification (controller check)
if ($workout->user_id !== auth()->id()) {
    abort(403, 'This workout does not belong to you.');
}
```

**Critical Analysis**

**Why Not Laravel Gates?**

Laravel Gates centralize authorization for complex scenarios with multiple permission rules. This application has one rule: ownership equals permission. The explicit check states the rule directly without abstraction, making authorization logic immediately visible in controllers.

**Authentication Strategy: Sessions vs Tokens**

Session-based authentication stores user state on the server and identifies users through a session cookie. This approach provides built-in CSRF protection, immediate session invalidation on logout, and a straightforward development workflow.

Token-based authentication (e.g. JWT) is better suited to distributed or multi-client systems, but would require additional tooling and client-side token management. For a single-server academic application, sessions provide the best balance between security and simplicity.

**Architectural Limitations: No Collaboration**

The current design assumes complete data isolation. Each workout belongs to a single user and permissions are binary (owned or not owned). Supporting collaborative features, such as shared workouts or trainer access, would require a many-to-many relationship and a policy-based authorization system. The current implementation intentionally avoids this complexity while acknowledging how the architecture would need to evolve if requirements changed.


### 2. Eloquent Relationships & Advanced Queries

**What It Is**

The application uses Laravel's Eloquent ORM to model a three-table hierarchy: `users`, `workouts`, and `exercises`. These tables are connected using one-to-many relationships, allowing each workout to contain multiple exercises.

**Why This Approach**

Assignment 1 stored all workout data in a single table. Assignment 2 introduces exercises as distinct entities, each with workout-specific attributes such as sets, repetitions, or duration. Separating this data into related tables improves normalisation and allows greater flexibility.

**Implementation**

Foreign key constraints enforce referential integrity:
```php
// workouts migration
$table->foreignId('user_id')->constrained()->onDelete('cascade');

// exercises migration
$table->foreignId('workout_id')->constrained()->onDelete('cascade');
```

Eloquent relationships define how models interact:
```php
// Workout model
public function exercises(): HasMany
{
    return $this->hasMany(Exercise::class);
}
```

Advanced searching is implemented using `whereHas()`:
```php
public function scopeSearch(Builder $query, string $search): Builder
{
    return $query->where(function (Builder $q) use ($search) {
        $q->where('title', 'LIKE', "%{$search}%")
          ->orWhere('type', 'LIKE', "%{$search}%")
          ->orWhere('difficulty', 'LIKE', "%{$search}%")
          ->orWhereHas('exercises', function (Builder $exerciseQuery) use ($search) {
              $exerciseQuery->where('name', 'LIKE', "%{$search}%");
          });
    });
}
```

This allows users to search for workouts based on title, type, difficulty, or exercise names.

**Critical Analysis**

A many-to-many relationship could allow exercises to be reused across workouts, but because exercises contain workout-specific data, a one-to-many relationship is more appropriate. The `whereHas()` query generates an efficient SQL EXISTS subquery, avoiding the need to load all related exercises into memory.

Database-level cascade deletes ensure data integrity automatically when users delete accounts, rather than requiring application cleanup code.

One limitation is the lack of eager loading, which may cause N+1 queries when displaying workouts with exercises. This could be addressed by using `with('exercises')` in future iterations.


### 3. Query Scopes (Fat Models, Skinny Controllers)

**What It Is**

Query scopes encapsulate reusable query logic within Eloquent models, allowing constraints to be reused and chained cleanly.

**Why This Approach**

In Assignment 1, query logic was duplicated across controllers. Moving this logic into scopes reduces repetition and keeps controllers focused on request handling rather than database concerns.

**Implementation**

Scopes are defined on the model:
```php
public function scopeForUser(Builder $query, int $userId): Builder
{
    return $query->where('user_id', $userId);
}

public function scopeDifficulty(Builder $query, string $difficulty): Builder
{
    return $query->where('difficulty', $difficulty);
}

public function scopeSearch(Builder $query, string $search): Builder
{
    return $query->where(function (Builder $q) use ($search) {
        $q->where('title', 'LIKE', "%{$search}%")
          ->orWhere('type', 'LIKE', "%{$search}%")
          ->orWhereHas('exercises', function (Builder $ex) use ($search) {
              $ex->where('name', 'LIKE', "%{$search}%");
          });
    });
}
```

Controllers use scopes to build filtered queries efficiently:
```php
$beginnerWorkouts = Workout::forUser(auth()->id())
    ->search($search)
    ->difficulty('beginner')
    ->paginate(4)
    ->withQueryString();

$intermediateWorkouts = Workout::forUser(auth()->id())
    ->search($search)
    ->difficulty('intermediate')
    ->paginate(4)
    ->withQueryString();

$advancedWorkouts = Workout::forUser(auth()->id())
    ->search($search)
    ->difficulty('advanced')
    ->paginate(4)
    ->withQueryString();
```

The withQueryString() method maintains search parameters across paginated pages.

**Critical Analysis**

Query scopes integrate naturally with Eloquent features such as pagination and eager loading, without introducing additional abstraction layers. They also improve testability, as each scope can be tested independently.

A limitation is that complex scopes containing multiple OR conditions can conflict when chained. For more complex filtering scenarios, a pipeline-based approach could be more suitable.


### 4. Tailwind CSS & Responsive Design

**What It Is**

Tailwind CSS is a utility-first CSS framework that provides low-level utility classes for building custom designs. Rather than relying on predefined components, styling decisions are made directly in the markup using consistent design tokens.

**Why This Approach**

Assignment 1 used custom semantic CSS. For Assignment 2, Tailwind enabled faster iteration on responsive layouts and enforced consistency through a shared spacing and colour system. This approach aligns well with component-based Blade templates.

**Implementation**

Tailwind CSS v4 uses the new `@theme` directive in `resources/css/app.css` to define custom design tokens:
```css
@import "tailwindcss";

@theme {
  --color-primary: #1a4d7a;
  --color-primary-light: #2196f3;
  --color-primary-dark: #0d47a1;
  --color-bg-light: #e3f2fd;
  --color-green: #4caf50;
  --color-yellow: #ffc107;
  --color-red: #f44336;
}

@layer utilities {
  .bg-primary {
    background-color: var(--color-primary);
  }
  .text-primary {
    color: var(--color-primary);
  }
}
```

This approach uses CSS custom properties with Tailwind's utility layer system, providing consistent design tokens across the application.

Responsive utilities are used throughout the UI:
```html
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
    <div class="bg-white p-4 rounded-lg shadow-md">
        <h2 class="text-base md:text-lg">Beginner</h2>

<h1 class="text-2xl md:text-4xl font-bold">
    Workout Tracker
</h1>
```

**BMI Calculator Integration**

The profile page demonstrates practical integration of Tailwind utilities with vanilla JavaScript. The BMI calculator uses CSS gradients for visual representation and JavaScript for dynamic positioning:
```javascript
function calculatePosition(bmi) {
    const containerWidth = container.offsetWidth;
    let percentage;
    
    if (bmi <= 18.5) {
        percentage = (bmi / 18.5) * 46.25;
    } else if (bmi <= 25) {
        percentage = 46.25 + ((bmi - 18.5) / (25 - 18.5)) * 16.25;
    } else if (bmi <= 30) {
        percentage = 62.5 + ((bmi - 25) / (30 - 25)) * 12.5;
    } else {
        percentage = 75 + ((bmi - 30) / 10) * 25;
        if (percentage > 100) percentage = 100;
    }
    
    return (percentage / 100) * containerWidth;
}
```

The gradient represents BMI categories with medical thresholds, styled using Tailwind utilities and custom CSS:
```html
<div class="h-10 rounded-full" style="background: linear-gradient(to right, 
    #ffc107 0%, #ffc107 46.25%,
    #4caf50 46.25%, #4caf50 62.5%,
    #ff9800 62.5%, #ff9800 75%,
    #f44336 75%, #f44336 100%);">
</div>
```

This implementation avoids external widgets or static images, providing immediate client-side feedback without server requests. Server-side calculation in the User model ensures data consistency, while client-side positioning creates interactive visualization demonstrating integration of backend data with frontend interactivity.

**Critical Analysis**

**Mobile-First Strategy:** Tailwind's mobile-first approach applies base classes to all screens, with `md:` and `lg:` prefixes for larger viewports. This prevents mobile devices from downloading unused desktop styles.

**@theme Directive (Tailwind v4):** Uses CSS custom properties instead of JavaScript config files. Design tokens are defined directly in CSS via `@theme`, with custom utilities added through `@layer utilities`.

**Trade-offs:** HTML becomes verbose with multiple utility classes. However, colocated styling in templates improves maintainability for component-based architectures.

**Incremental Adoption:** The login page uses custom CSS as it was developed before Tailwind integration. Retrofitting requires rewriting class names and testing responsive behavior—a time investment not prioritized for a single authentication page. This reflects real-world migration challenges where inconsistent styling approaches reduce maintainability.

**Limitation:** Learning curve for utility naming conventions, but productivity gains justify the investment for new development.

## Database Schema

- **users**: Authentication data (id, name, email, password)
- **workouts**: User workouts (id, user_id, title, type, difficulty, date)
- **exercises**: Workout exercises (id, workout_id, name, sets, reps, duration)

Foreign key constraints with cascade deletes ensure referential integrity.

## Technologies

- **Laravel 11**: PHP framework with Eloquent ORM, authentication, and Blade templating
- **Tailwind CSS 4.1**: Utility-first CSS framework for responsive design
- **MySQL 8.0**: Relational database with foreign key constraints
- **Node.js**: JavaScript runtime for Tailwind CSS compilation

## Conclusion

Assignment 2 transforms Assignment 1 into a multi-tenant application, focusing on depth rather than superficial features: implementing authentication with row-level security, relational data modeling, architectural patterns, and responsive design.

Authentication ensures data isolation and solves privacy concerns, while the database uses a normalized three-table hierarchy with foreign key constraints for complex queries. Query scopes reduce code duplication and improve testability. Tailwind CSS provides a consistent mobile-first interface, with examples like the BMI calculator showing backend-frontend integration.

Each feature represents a deliberate technical decision with justified trade-offs, analyzed from a developer perspective to meet assessment criteria for demonstrating comprehensive web development understanding.