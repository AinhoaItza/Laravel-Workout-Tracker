<x-layout title="Add new workout">
    <h1>Add a new workout</h1>

    <form method="POST" action="{{ route('workouts.store') }}">
        {{-- add @error for validation after we have the following key requirements of the assingment--}}
        {{-- @csrf — CSRF = Cross-Site Request Forgery, inserts a hidden CSRF token input. Required for POST/PUT/PATCH/DELETE form requests --}}
        @csrf

        <div>
            <label for="title">Exercise name:</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" />
            @error('title')
            <span class="error">{{$message}}</span>
            @enderror
        </div>

        <div>
            <label for="type">Type:</label>
            <select id="type" name="type">
                <option value="">Select type</option>
                <option value="cardio" {{ old('type') == 'cardio' ? 'selected' : '' }}>Cardio</option>
                <option value="strength" {{ old('type') == 'strength' ? 'selected' : '' }}>Strength</option>
                <option value="flexibility" {{ old('type') == 'flexibility' ? 'selected' : '' }}>Flexibility</option>
                <option value="balance" {{ old('type') == 'balance' ? 'selected' : '' }}>Balance</option>
            </select>
            @error('type')
            <span class="error">{{$message}}</span>
            @enderror
        </div>

        <div>
            <label for="duration">Duration (minutes):</label>
            <input type="number" id="duration" name="duration" value="{{ old('duration') }}" />
            @error('duration')
            <span class="error">{{$message}}</span>
            @enderror
        </div>

        <div>
            <label for="calories">Calories burned:</label>
            <input type="number" id="calories" name="calories" value="{{ old('calories') }}" />
            @error('calories')
            <span class="error">{{$message}}</span>
            @enderror
        </div>

        <div>
            <label for="difficulty">Difficulty:</label>
            <select id="difficulty" name="difficulty">
                <option value="">Select difficulty</option>
                <option value="beginner" {{ old('difficulty') == 'beginner' ? 'selected' : '' }}>Beginner</option>
                <option value="intermediate" {{ old('difficulty') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                <option value="advanced" {{ old('difficulty') == 'advanced' ? 'selected' : '' }}>Advanced</option>
            </select>
            @error('difficulty')
            <span class="error">{{$message}}</span>
            @enderror
        </div>

        <div>
            <label for="date">Date:</label>
            <input type="date" id="date" name="date" value="{{ old('date') }}" />
            @error('date')
            <span class="error">{{$message}}</span>
            @enderror
        </div>

        <div>
            <label for="notes">Notes:</label>
            <textarea id="notes" name="notes" rows="4">{{ old('notes') }}</textarea>
            @error('notes')
            <span class="error">{{$message}}</span>
            @enderror
        </div>

        <div>
            <button type="submit" class="btn-grupo">Save the workout</button>
            <a href="{{ route('workouts.index') }}" class="btn-cancel">Cancel</a>
        </div>
    </form>
</x-layout>