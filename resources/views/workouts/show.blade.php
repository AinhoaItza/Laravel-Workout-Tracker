<x-layout title="Workout Details">
    <h1 class="text-[#0d47a1] text-3xl font-bold mb-5 mt-0 border-b-4 border-[#2196f3] pb-3">{{ $workout->title }}</h1>

    @if(session('success'))
        <div class="bg-green-100 border-2 border-green-300 text-green-800 px-4 py-3 rounded mb-5 font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Workout Details Card --}}
    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <p class="my-3 text-[15px] leading-relaxed"><strong class="text-[#0d47a1] font-semibold">Type:</strong> {{ ucfirst($workout->type) }}</p>
        <p class="my-3 text-[15px] leading-relaxed"><strong class="text-[#0d47a1] font-semibold">Duration:</strong> {{ $workout->getFormattedDuration() }}</p>
        <p class="my-3 text-[15px] leading-relaxed"><strong class="text-[#0d47a1] font-semibold">Calories burned:</strong> {{ $workout->calories ?? 'N/A' }}</p>
        <p class="my-3 text-[15px] leading-relaxed">
            <strong class="text-[#0d47a1] font-semibold">Difficulty:</strong>
            <span class="{{ $workout->getDifficultyBadge() }} inline-block mx-2 px-3 py-1 rounded font-bold">
                {{ ucfirst($workout->difficulty) }}
            </span>
        </p>
        <p class="my-3 text-[15px] leading-relaxed"><strong class="text-[#0d47a1] font-semibold">Date:</strong> {{ $workout->getFormattedDate() }}</p>
        @if($workout->notes)
        <p class="my-3 text-[15px] leading-relaxed"><strong class="text-[#0d47a1] font-semibold">Notes:</strong> {{ $workout->notes }}</p>
        @endif
    </div>

    {{-- Exercises Section --}}
    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <div class="flex justify-between items-center mb-5">
            <h2 class="text-[#0d47a1] text-xl font-bold m-0">Exercises ({{ $workout->exercises()->count() }})</h2>
            <a href="{{ route('exercises.create', $workout) }}">
                <button class="bg-green-500 text-white px-5 py-2 border-0 rounded cursor-pointer font-semibold text-sm uppercase hover:bg-green-600 transition-colors">Add Exercise</button>
            </a>
        </div>

        @if($exercises->isEmpty())
            <div class="text-center py-10 text-gray-400 italic">
                No exercises added yet. Click "Add Exercise" to get started!
            </div>
        @else
            @foreach($exercises as $exercise)
                <div class="border-2 border-blue-100 rounded-lg p-4 bg-gray-50 mb-4">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-[#0d47a1] text-lg font-semibold m-0 mb-3">{{ $exercise->name }}</h3>
                            
                            <div class="flex gap-8 mb-3 text-sm">
                                <div>
                                    <strong class="text-gray-600">Sets:</strong>
                                    <span class="text-[#1a4d7a] font-semibold">{{ $exercise->sets }}</span>
                                </div>
                                <div>
                                    <strong class="text-gray-600">Reps:</strong>
                                    <span class="text-[#1a4d7a] font-semibold">{{ $exercise->reps }}</span>
                                </div>
                                @if($exercise->duration)
                                    <div>
                                        <strong class="text-gray-600">Duration:</strong>
                                        <span class="text-[#1a4d7a] font-semibold">{{ $exercise->duration }} min</span>
                                    </div>
                                @endif
                            </div>

                            @if($exercise->notes)
                                <div class="mt-3 p-3 bg-white rounded text-gray-700 text-sm">
                                    <strong class="text-[#0d47a1]">Notes:</strong> {{ $exercise->notes }}
                                </div>
                            @endif
                        </div>

                        <div class="flex gap-3 ml-5">
                            <a href="{{ route('exercises.edit', [$workout, $exercise]) }}">
                                <button class="bg-[#2196f3] text-white px-4 py-2 border-0 rounded cursor-pointer font-semibold text-xs uppercase hover:bg-[#1976d2] transition-colors">Edit</button>
                            </a>
                            
                            <form method="POST" action="{{ route('exercises.destroy', [$workout, $exercise]) }}" class="inline m-0 p-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this exercise?')" class="bg-red-500 text-white px-4 py-2 border-0 rounded cursor-pointer font-semibold text-xs uppercase hover:bg-red-600 transition-colors">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Pagination --}}
            @if($exercises->hasPages())
                <div class="flex justify-center mt-8">
                    {{ $exercises->links('pagination.pagCustom') }}
                </div>
            @endif
        @endif
    </div>

    {{-- Action Buttons --}}
    <div class="flex gap-3 items-center mt-5 mb-8">
        <a href="{{ route('workouts.index') }}">
            <button class="bg-[#1a4d7a] text-white px-5 py-3 border-0 rounded cursor-pointer font-semibold text-sm uppercase hover:bg-[#2196f3] transition-colors">Back to all workouts</button>
        </a>
        <a href="{{ route('workouts.edit', $workout->id) }}">
            <button class="bg-[#1a4d7a] text-white px-5 py-3 border-0 rounded cursor-pointer font-semibold text-sm uppercase hover:bg-[#2196f3] transition-colors">Edit</button>
        </a>
        <form method="POST" action="{{ route('workouts.destroy', $workout->id) }}" class="inline m-0 p-0">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Are you sure you want to delete this workout and all its exercises?')" class="bg-[#1a4d7a] text-white px-5 py-3 border-0 rounded cursor-pointer font-semibold text-sm uppercase hover:bg-[#2196f3] transition-colors">Delete</button>
        </form>
    </div>
</x-layout>