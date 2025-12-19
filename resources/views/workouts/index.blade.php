<x-layout title="List the workouts">
   <h1 class="text-[#0d47a1] text-2xl md:text-4xl font-bold {{ $search ? 'mb-2' : 'mb-6' }} mt-0 border-b-4 border-[#2196f3] pb-3">Stay Fit with Smart Workout Tracking</h1>

    <!-- Search bar -->
    <div class="{{ $search ? 'mb-2' : 'mb-6' }}">
        <form action="{{ route('workouts.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2 items-stretch sm:items-center bg-white p-2 rounded-lg shadow-md">
            <input type="text" name="search" placeholder="Search workouts and exercises..."
                value="{{ request('search') }}"
                class="flex-1 px-4 py-3 border-2 border-blue-light rounded text-sm focus:outline-none focus:border-primary-light">
            <button type="submit"
                class="px-5 py-3 bg-primary text-white border-0 rounded cursor-pointer font-semibold uppercase text-sm hover:bg-primary-light transition-colors">
                Search
            </button>
            @if ($search)
                <a href="/workouts"
                    class="px-5 py-3 text-white bg-red no-underline rounded font-semibold uppercase text-sm hover:bg-red-600 transition-colors text-center">
                    Clear
                </a>
            @endif
        </form>
    </div>

    @if ($search)
        <h2 class="text-primary-dark mb-2 text-lg md:text-xl">Search results for "{{ $search }}" ({{ $workouts->total }})</h2>

        @if ($workouts->count > 0)
            {{-- Display search results in 3 columns (each column paginates independently) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 mt-3">
                {{-- Beginner Results --}}
                <div class="bg-white p-4 rounded-lg shadow-md">
                    <h2 class="mt-0 p-3 rounded bg-green text-white text-center text-base md:text-lg font-bold">Beginner</h2>
                    @if ($beginnerWorkouts->count() > 0)
                        @foreach ($beginnerWorkouts as $workout)
                            <p class="my-2 p-3 bg-gray-light rounded transition-colors hover:bg-blue-50 text-sm md:text-base">
                                <a href="{{ route('workouts.show', $workout->id) }}"
                                    class="text-primary-dark no-underline font-medium hover:text-primary hover:underline break-words">
                                    {{ $workout->title }}
                                </a>

                                @php
                                    $matchingExercises = $workout->exercises->filter(function ($exercise) use ($search) {
                                        return stripos($exercise->name, $search) !== false;
                                    });
                                @endphp

                                @if ($matchingExercises->count() > 0)
                                    <span class="text-xs md:text-sm text-gray-medium">
                                        💪 {{ $matchingExercises->pluck('name')->implode(', ') }}
                                    </span>
                                @endif
                            </p>
                        @endforeach
                    @else
                        <p class="italic text-gray-medium text-center p-3 text-sm">No beginner results</p>
                    @endif
                </div>

                {{-- Intermediate Results --}}
                <div class="bg-white p-4 rounded-lg shadow-md">
                    <h2 class="mt-0 p-3 rounded bg-yellow text-black text-center text-base md:text-lg font-bold">Intermediate</h2>
                    @if ($intermediateWorkouts->count() > 0)
                        @foreach ($intermediateWorkouts as $workout)
                            <p class="my-2 p-3 bg-gray-light rounded transition-colors hover:bg-blue-50 text-sm md:text-base">
                                <a href="{{ route('workouts.show', $workout->id) }}"
                                    class="text-primary-dark no-underline font-medium hover:text-primary hover:underline break-words">
                                    {{ $workout->title }}
                                </a>

                                @php
                                    $matchingExercises = $workout->exercises->filter(function ($exercise) use ($search) {
                                        return stripos($exercise->name, $search) !== false;
                                    });
                                @endphp

                                @if ($matchingExercises->count() > 0)
                                    <span class="text-xs md:text-sm text-gray-medium">
                                        💪 {{ $matchingExercises->pluck('name')->implode(', ') }}
                                    </span>
                                @endif
                            </p>
                        @endforeach
                    @else
                        <p class="italic text-gray-medium text-center p-3 text-sm">No intermediate results</p>
                    @endif
                </div>

                {{-- Advanced Results --}}
                <div class="bg-white p-4 rounded-lg shadow-md">
                    <h2 class="mt-0 p-3 rounded bg-red text-white text-center text-base md:text-lg font-bold">Advanced</h2>
                    @if ($advancedWorkouts->count() > 0)
                        @foreach ($advancedWorkouts as $workout)
                            <p class="my-2 p-3 bg-gray-light rounded transition-colors hover:bg-blue-50 text-sm md:text-base">
                                <a href="{{ route('workouts.show', $workout->id) }}"
                                    class="text-primary-dark no-underline font-medium hover:text-primary hover:underline break-words">
                                    {{ $workout->title }}
                                </a>

                                @php
                                    $matchingExercises = $workout->exercises->filter(function ($exercise) use ($search) {
                                        return stripos($exercise->name, $search) !== false;
                                    });
                                @endphp

                                @if ($matchingExercises->count() > 0)
                                    <span class="text-xs md:text-sm text-gray-medium">
                                        💪 {{ $matchingExercises->pluck('name')->implode(', ') }}
                                    </span>
                                @endif
                            </p>
                        @endforeach
                    @else
                        <p class="italic text-gray-medium text-center p-3 text-sm">No advanced results</p>
                    @endif
                </div>
            </div>

            {{-- Pagination - uses any column that has pages --}}
            @if ($beginnerWorkouts->hasPages() || $intermediateWorkouts->hasPages() || $advancedWorkouts->hasPages())
                <div class="flex justify-center mt-4">
                    {{ $beginnerWorkouts->links('pagination.pagCustom') }}
                </div>
            @endif
        @else
            <p class="text-center text-gray-medium py-10 text-sm md:text-base">No workouts found matching your search criteria: "{{ $search }}"</p>
        @endif
    @else
        {{-- Default view: Display workouts grouped by difficulty in responsive grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 mt-6">
            <!-- Beginner Workouts -->
            <div class="bg-white p-4 rounded-lg shadow-md">
                <h2 class="mt-0 p-3 rounded bg-green text-white text-center text-base md:text-lg font-bold">Beginner</h2>
                @if ($beginnerWorkouts->count() > 0)
                    @foreach ($beginnerWorkouts as $workout)
                        <p class="my-2 p-3 bg-gray-light rounded transition-colors hover:bg-blue-50 text-sm md:text-base">
                            <a href="{{ route('workouts.show', $workout->id) }}"
                                class="text-primary-dark no-underline font-medium hover:text-primary hover:underline break-words">
                                {{ $workout->title }}
                            </a>
                        </p>
                    @endforeach
                @else
                    <p class="italic text-gray-medium text-center p-3 text-sm">No beginner workouts yet.</p>
                @endif
            </div>

            <!-- Intermediate Workouts -->
            <div class="bg-white p-4 rounded-lg shadow-md">
                <h2 class="mt-0 p-3 rounded bg-yellow text-black text-center text-base md:text-lg font-bold">Intermediate</h2>
                @if ($intermediateWorkouts->count() > 0)
                    @foreach ($intermediateWorkouts as $workout)
                        <p class="my-2 p-3 bg-gray-light rounded transition-colors hover:bg-blue-50 text-sm md:text-base">
                            <a href="{{ route('workouts.show', $workout->id) }}"
                                class="text-primary-dark no-underline font-medium hover:text-primary hover:underline break-words">
                                {{ $workout->title }}
                            </a>
                        </p>
                    @endforeach
                @else
                    <p class="italic text-gray-medium text-center p-3 text-sm">No intermediate workouts yet.</p>
                @endif
            </div>

            <!-- Advanced Workouts -->
            <div class="bg-white p-4 rounded-lg shadow-md">
                <h2 class="mt-0 p-3 rounded bg-red text-white text-center text-base md:text-lg font-bold">Advanced</h2>
                @if ($advancedWorkouts->count() > 0)
                    @foreach ($advancedWorkouts as $workout)
                        <p class="my-2 p-3 bg-gray-light rounded transition-colors hover:bg-blue-50 text-sm md:text-base">
                            <a href="{{ route('workouts.show', $workout->id) }}"
                                class="text-primary-dark no-underline font-medium hover:text-primary hover:underline break-words">
                                {{ $workout->title }}
                            </a>
                        </p>
                    @endforeach
                @else
                    <p class="italic text-gray-medium text-center p-3 text-sm">No advanced workouts yet.</p>
                @endif
            </div>
        </div>

        <!-- Single Pagination Controls for ALL Columns -->
        @if ($beginnerWorkouts->hasPages() || $intermediateWorkouts->hasPages() || $advancedWorkouts->hasPages())
            <div class="flex justify-center mt-8">
                {{ $beginnerWorkouts->links('pagination.pagCustom') }}
            </div>
        @endif
    @endif
</x-layout>