<x-layout title="Workout Details">
    <h1>{{ $workout->title }}</h1>

    <div class="workout-details">
        <p><strong>Type:</strong> {{ ucfirst($workout->type) }}</p>
        <p><strong>Duration:</strong> {{ $workout->getFormattedDuration() }}</p>
        <p><strong>Calories burned:</strong> {{ $workout->calories ?? 'N/A' }}</p>
        <p><strong>Difficulty:</strong>
            <span class="{{ $workout->getDifficultyBadge() }}">
                {{ ucfirst($workout->difficulty) }}
            </span>
        </p>
        <p><strong>Date:</strong> {{ $workout->getFormattedDate() }}</p>

        @if($workout->notes)
        <p><strong>Notes:</strong> {{ $workout->notes }}</p>
        @endif
    </div>

    <div class="actions">
        <a href="{{ route('workouts.index') }}">
            <button>Back to all workouts</button>
        </a>
        <a href="{{ route('workouts.edit', $workout->id) }}">
            <button>Edit</button>
        </a>
        <form method="POST" action="{{ route('workouts.destroy', $workout->id) }}">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Are you sure you want to delete this workout?')">Delete</button>
        </form>
    </div>
</x-layout>