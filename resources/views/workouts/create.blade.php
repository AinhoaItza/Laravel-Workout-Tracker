<x-layout title="Add new workout">
    <h1 class="text-[#0d47a1] text-3xl font-bold mb-5 mt-0 border-b-4 border-[#2196f3] pb-3">Add a new workout</h1>

    <form method="POST" action="{{ route('workouts.store') }}" class="w-full bg-white p-5 rounded-lg shadow-md grid grid-cols-2 gap-5">
        {{-- @csrf — CSRF = Cross-Site Request Forgery, inserts a hidden CSRF token input --}}
        @csrf

        <div>
            <label for="title" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Exercise name:</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" 
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] transition-colors" />
            @error('title')
            <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="type" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Type:</label>
            <select id="type" name="type" 
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] bg-white cursor-pointer transition-colors">
                <option value="">Select type</option>
                <option value="cardio" {{ old('type') == 'cardio' ? 'selected' : '' }}>Cardio</option>
                <option value="strength" {{ old('type') == 'strength' ? 'selected' : '' }}>Strength</option>
                <option value="flexibility" {{ old('type') == 'flexibility' ? 'selected' : '' }}>Flexibility</option>
                <option value="balance" {{ old('type') == 'balance' ? 'selected' : '' }}>Balance</option>
            </select>
            @error('type')
            <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="duration" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Duration (minutes):</label>
            <input type="number" id="duration" name="duration" value="{{ old('duration') }}" 
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] transition-colors" />
            @error('duration')
            <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="calories" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Calories burned:</label>
            <input type="number" id="calories" name="calories" value="{{ old('calories') }}" 
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] transition-colors" />
            @error('calories')
            <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="difficulty" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Difficulty:</label>
            <select id="difficulty" name="difficulty" 
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] bg-white cursor-pointer transition-colors">
                <option value="">Select difficulty</option>
                <option value="beginner" {{ old('difficulty') == 'beginner' ? 'selected' : '' }}>Beginner</option>
                <option value="intermediate" {{ old('difficulty') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                <option value="advanced" {{ old('difficulty') == 'advanced' ? 'selected' : '' }}>Advanced</option>
            </select>
            @error('difficulty')
            <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="date" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Date:</label>
            <input type="date" id="date" name="date" value="{{ old('date') }}" 
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] transition-colors" />
            @error('date')
            <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2">
            <label for="notes" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Notes:</label>
            <textarea id="notes" name="notes" rows="4" 
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] resize-y min-h-[70px] transition-colors">{{ old('notes') }}</textarea>
            @error('notes')
            <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2 flex gap-3">
            <button type="submit" class="bg-[#1a4d7a] text-white px-8 py-3 border-0 rounded cursor-pointer font-semibold text-sm uppercase hover:bg-[#2196f3] transition-colors">
                Save the workout
            </button>
            <a href="{{ route('workouts.index') }}" class="bg-[#9e9e9e] text-white px-8 py-3 border-0 rounded cursor-pointer font-semibold text-sm uppercase hover:bg-[#757575] transition-colors no-underline inline-flex items-center justify-center">
                Cancel
            </a>
        </div>
    </form>
</x-layout>