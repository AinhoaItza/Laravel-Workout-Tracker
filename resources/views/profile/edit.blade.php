<x-layout title="My Profile">
    <h1 class="text-[#0d47a1] text-3xl font-bold mb-5 mt-0 border-b-4 border-[#2196f3] pb-3">My Profile</h1>

    {{-- Success message --}}
    @if(session('success'))
        <div class="bg-green-100 border-2 border-green-300 text-green-800 px-4 py-3 rounded mb-5 font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Profile Form --}}
    <form method="POST" action="{{ route('profile.update') }}" class="w-full bg-white p-5 rounded-lg shadow-md grid grid-cols-2 gap-5 mb-5">
        @csrf
        @method('PATCH')

        <div>
            <label for="name" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Full Name:</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] transition-colors">
            @error('name')
                <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="email" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Email:</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] transition-colors">
            @error('email')
                <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="weight_kg" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Weight (kg):</label>
            <input type="number" step="0.1" id="weight_kg" name="weight_kg" value="{{ old('weight_kg', $user->weight_kg) }}" placeholder="e.g., 65.5"
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] transition-colors">
            @error('weight_kg')
                <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
            <small class="block text-gray-600 text-xs mt-1">Optional - Used for BMI calculation</small>
        </div>

        <div>
            <label for="height_cm" class="block mb-2 font-semibold text-[#0d47a1] text-sm">Height (cm):</label>
            <input type="number" id="height_cm" name="height_cm" value="{{ old('height_cm', $user->height_cm) }}" placeholder="e.g., 170"
                class="w-full px-3 py-2 border-2 border-[#bbdefb] rounded text-sm focus:outline-none focus:border-[#2196f3] transition-colors">
            @error('height_cm')
                <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span>
            @enderror
            <small class="block text-gray-600 text-xs mt-1">Optional - Used for BMI calculation</small>
        </div>

        <div class="col-span-2 flex gap-3">
            <button type="submit" class="bg-[#1a4d7a] text-white px-8 py-3 border-0 rounded cursor-pointer font-semibold text-sm uppercase hover:bg-[#2196f3] transition-colors">
                Update Profile
            </button>
            <a href="/workouts" class="bg-[#9e9e9e] text-white px-8 py-3 border-0 rounded cursor-pointer font-semibold text-sm uppercase hover:bg-[#757575] transition-colors no-underline inline-flex items-center justify-center">
                Cancel
            </a>
        </div>
    </form>

    {{-- BMI Card with Progress Bar --}}
    @if($user->weight_kg && $user->height_cm)
        <div class="bg-white p-8 rounded-xl shadow-md">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-[#0d47a1] m-0 mb-1 text-3xl font-bold">Your Body Mass Index</h2>
                    <div class="text-gray-600">Track your health progress</div>
                </div>
                <div class="text-right">
                    <div class="text-5xl font-bold text-[#1a4d7a] leading-none">{{ $user->getBmi() }}</div>
                    @php
                        $category = $user->getBmiCategory();
                        $colorClass = match($category) {
                            'Underweight' => 'text-yellow-500',
                            'Normal' => 'text-green-500',
                            'Overweight' => 'text-orange-500',
                            'Obese' => 'text-red-500',
                            default => 'text-gray-500'
                        };
                    @endphp
                    <div class="{{ $colorClass }} font-bold text-lg">{{ $category }}</div>
                </div>
            </div>
            
            {{-- Progress bar --}}
            <div id="bmi-bar-container" class="relative h-10 rounded-full mb-4 overflow-visible">
                <div class="h-full rounded-full" style="background: linear-gradient(to right, 
                    #ffc107 0%, 
                    #ffc107 46.25%,
                    #4caf50 46.25%, 
                    #4caf50 62.5%, 
                    #ff9800 62.5%, 
                    #ff9800 75%, 
                    #f44336 75%, 
                    #f44336 100%);"></div>
                <div id="bmi-indicator" class="absolute -top-9 bg-black text-white px-3 py-1 rounded font-bold whitespace-nowrap -translate-x-1/2">
                    You: {{ $user->getBmi() }}
                </div>
                <div id="bmi-line" class="absolute -top-1 w-1 h-12 bg-black -translate-x-1/2"></div>
            </div>
            
            <div class="flex justify-between text-xs text-gray-600">
                <div>0</div>
                <div>18.5</div>
                <div>25</div>
                <div>30</div>
                <div>40+</div>
            </div>
        </div>

        <script>
            // Calculation to match gradient
            const bmi = {{ $user->getBmi() }};
            const container = document.getElementById('bmi-bar-container');
            const indicator = document.getElementById('bmi-indicator');
            const line = document.getElementById('bmi-line');
            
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
            
            const position = calculatePosition(bmi);
            indicator.style.left = position + 'px';
            line.style.left = position + 'px';
        </script>
    @else
        <div class="bg-yellow-50 border-2 border-yellow-400 p-5 rounded-lg">
            <h3 class="mt-0 text-yellow-800">📊 Complete Your Profile</h3>
            <p class="m-0 text-yellow-800">Add your weight and height to calculate your BMI and track your fitness progress!</p>
        </div>
    @endif
</x-layout>