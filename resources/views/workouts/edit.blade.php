<x-layout title="Edit workout">
    <h1>Edit the details for {{ $workout->title }}</h1>
    <!-- route() helper generates URLs from named routes with parameters - Laravel Docs: https://laravel.com/docs/11.x/routing#generating-urls-to-named-routes -->
    <form action="{{ route('workouts.update', $workout->id) }}" method="POST">
        @csrf
        @method('PATCH')
        
        <div>
            <label for="title">Exercise name:</label>
            <!-- Laravel Validation: https://laravel.com/docs/11.x/validation#quick-displaying-the-validation-errors -->
            <input type="text" id="title" name="title" value="{{ old('title', $workout->title) }}">
            @error('title')
              <span class="error">{{$message}}</span>
            @enderror
        </div>
        
        <div>
            <label for="type">Type:</label>
            <select id="type" name="type">
                <option value="">Select type</option>
                <option value="cardio" {{ old('type', $workout->type) == 'cardio' ? 'selected' : '' }}>Cardio</option>
                <option value="strength" {{ old('type', $workout->type) == 'strength' ? 'selected' : '' }}>Strength</option>
                <option value="flexibility" {{ old('type', $workout->type) == 'flexibility' ? 'selected' : '' }}>Flexibility</option>
                <option value="balance" {{ old('type', $workout->type) == 'balance' ? 'selected' : '' }}>Balance</option>
            </select>
            @error('type')
              <span class="error">{{$message}}</span>
            @enderror
        </div>
        
        <div>
            <label for="duration">Duration (minutes):</label>
            <input type="number" id="duration" name="duration" value="{{ old('duration', $workout->duration) }}">
            @error('duration')
              <span class="error">{{$message}}</span>
            @enderror
        </div>
        
        <div>
            <label for="calories">Calories burned:</label>
            <input type="number" id="calories" name="calories" value="{{ old('calories', $workout->calories) }}">
            @error('calories')
              <span class="error">{{$message}}</span>
            @enderror
        </div>
        
        <div>
            <label for="difficulty">Difficulty:</label>
            <select id="difficulty" name="difficulty">
                <option value="">Select difficulty</option>
                <option value="beginner" {{ old('difficulty', $workout->difficulty) == 'beginner' ? 'selected' : '' }}>Beginner</option>
                <option value="intermediate" {{ old('difficulty', $workout->difficulty) == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                <option value="advanced" {{ old('difficulty', $workout->difficulty) == 'advanced' ? 'selected' : '' }}>Advanced</option>
            </select>
            @error('difficulty')
              <span class="error">{{$message}}</span>
            @enderror
        </div>
        
        <div>
            <label for="date">Date:</label>
             <!-- Date is cast to Carbon instance via $casts in Model. format('Y-m-d') converts to HTML date input format -->
            <input type="date" id="date" name="date" value="{{ old('date', $workout->date->format('Y-m-d')) }}">
            @error('date')
              <span class="error">{{$message}}</span>
            @enderror
        </div>
        
        <div>
            <label for="notes">Notes:</label>
            <textarea id="notes" name="notes" rows="4">{{ old('notes', $workout->notes) }}</textarea>
            @error('notes')
              <span class="error">{{$message}}</span>
            @enderror
        </div>
        
        <div class="btn-group">
            <button type="submit">Save Changes</button>
            <a href="{{ route('workouts.show', $workout->id) }}" class="btn-cancel">Cancel</a>
        </div>
    </form>   
</x-layout>                                                                         