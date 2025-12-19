<x-layout title="Add Exercise">
    <h1 class="text-[#0d47a1] text-3xl font-bold mb-5 mt-0 border-b-4 border-[#2196f3] pb-3">Add Exercise to: {{ $workout->title }}</h1>

    <form method="POST" action="{{ route('exercises.store', $workout) }}" class="w-full bg-white p-5 rounded-lg shadow-md grid grid-cols-2 gap-5">
        @csrf

        <div class="col-span-2">
            <label for="name" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Exercise Name:</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] transition-colors">
            @error('name')
                <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="sets" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Sets:</label>
            <input type="number" id="sets" name="sets" value="{{ old('sets', 3) }}" min="1" max="100" required
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] transition-colors">
            @error('sets')
                <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="reps" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Reps:</label>
            <input type="number" id="reps" name="reps" value="{{ old('reps', 10) }}" min="1" max="1000" required
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] transition-colors">
            @error('reps')
                <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2">
            <label for="duration" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Duration (minutes, optional):</label>
            <input type="number" id="duration" name="duration" value="{{ old('duration') }}" min="1" placeholder="e.g., 5"
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] transition-colors">
            @error('duration')
                <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2">
            <label for="notes" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Notes (optional):</label>
            <textarea id="notes" name="notes" rows="4" placeholder="Any additional notes about this exercise..."
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] resize-y min-h-[70px] transition-colors">{{ old('notes') }}</textarea>
            @error('notes')
                <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-2 flex gap-3">
            <button type="submit" class="bg-[#1a4d7a] text-white px-8 py-3 border-0 rounded cursor-pointer font-semibold text-sm uppercase hover:bg-[#2196f3] transition-colors">
                Add Exercise
            </button>
            <a href="{{ route('workouts.show', $workout) }}" class="bg-[#9e9e9e] text-white px-8 py-3 border-0 rounded cursor-pointer font-semibold text-sm uppercase hover:bg-[#757575] transition-colors no-underline inline-flex items-center justify-center">
                Cancel
            </a>
        </div>
    </form>
</x-layout>