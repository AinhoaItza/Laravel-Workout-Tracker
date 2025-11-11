<!DOCTYPE HTML>
<html>

<head>
    <title>List the workouts</title>
    <meta http-equiv="content-type" content="text/html;charset=utf-8">
    <link href="{{asset('css/style.css')}}" type="text/css" rel="stylesheet">
</head>

<body>

    <x-layout title="List the workouts">
        <h1>Stay Fit with Smart Workout Tracking</h1>

        <!-- Search bar -->
        <div class="search-bar">
            <form action="{{ route('workouts.index') }}" method="GET">
                <input type="text" name="search" placeholder="Search workouts..." value="{{ request('search') }}">
                <button type="submit">Search</button>
                @if($search)
                <a href="/workouts">Clear</a>
                @endif
            </form>
        </div>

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

        <!-- View -->
        <div class="difficulty-columns">
            <!-- Beginner Workouts -->
            <div class="difficulty-column">
                <h2 class="column-header beginner-header">Beginner</h2>
                @if($beginnerWorkouts->count() > 0)
                @foreach ($beginnerWorkouts as $workout)
                <p>
                    <a href="{{ route('workouts.show', $workout->id) }}" class="workout-link">
                        {{ $workout->title }}
                    </a>
                </p>
                @endforeach
                @else
                <p class="no-workouts">No beginner workouts yet.</p>
                @endif
            </div>

            <!-- Intermediate Workouts -->
            <div class="difficulty-column">
                <h2 class="column-header intermediate-header">Intermediate</h2>
                @if($intermediateWorkouts->count() > 0)
                @foreach ($intermediateWorkouts as $workout)
                <p>
                    <a href="{{ route('workouts.show', $workout->id) }}" class="workout-link">
                        {{ $workout->title }}
                    </a>
                </p>
                @endforeach
                @else
                <p class="no-workouts">No intermediate workouts yet.</p>
                @endif
            </div>

            <!-- Advanced Workouts -->
            <div class="difficulty-column">
                <h2 class="column-header advanced-header">Advanced</h2>
                @if($advancedWorkouts->count() > 0)
                @foreach ($advancedWorkouts as $workout)
                <p>
                    <a href="{{ route('workouts.show', $workout->id) }}" class="workout-link">
                        {{ $workout->title }}
                    </a>
                </p>
                @endforeach
                @else
                <p class="no-workouts">No advanced workouts yet.</p>
                @endif
            </div>

        </div>

        <!-- Single Pagination Controls for ALL Columns -->
        <!-- Simple Pagination - Only Numbers -->
        @if($beginnerWorkouts->hasPages() || $intermediateWorkouts->hasPages() || $advancedWorkouts->hasPages())
        <div class="simple-pagination">
            {{ $beginnerWorkouts->links('pagination::bootstrap-4') }}
        </div>
        @endif
        </div>
        @endif
    </x-layout>
</body>

</html>