<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body class="bg-lighter font-sans m-0 p-0">
    {{-- Navigation --}}
    <nav class="bg-primary shadow-[0_2px_5px_rgba(0,0,0,0.2)] sticky top-0 z-[1000]">
        <div class="px-4 md:px-6 py-4">
            <div class="flex justify-between items-center">
                {{-- Mobile menu button --}}
                <button id="mobile-menu-button" class="md:hidden text-white p-2 hover:bg-primary-light rounded transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                {{-- Desktop left menu --}}
                <ul class="hidden md:flex gap-5 m-0 p-0 list-none">
                    @auth
                        <li><a href="/workouts"
                                class="text-white no-underline px-3 py-2 rounded transition-colors duration-300 font-medium text-base hover:bg-primary-light">Home</a>
                        </li>
                        <li><a href="/profile"
                                class="text-white no-underline px-3 py-2 rounded transition-colors duration-300 font-medium text-base hover:bg-primary-light">Profile</a>
                        </li>
                        <li><a href="/workouts/about"
                                class="text-white no-underline px-3 py-2 rounded transition-colors duration-300 font-medium text-base hover:bg-primary-light">About</a>
                        </li>
                        <li><a href="/workouts/create"
                                class="text-white no-underline px-3 py-2 rounded transition-colors duration-300 font-medium text-base hover:bg-primary-light">Add
                                New Workout</a></li>
                    @endauth

                    @guest
                        <li><a href="/"
                                class="text-white no-underline px-3 py-2 rounded transition-colors duration-300 font-medium text-base hover:bg-primary-light">Home</a>
                        </li>
                        <li><a href="/login"
                                class="text-white no-underline px-3 py-2 rounded transition-colors duration-300 font-medium text-base hover:bg-primary-light">Sign
                                In</a></li>
                    @endguest
                </ul>

                {{-- User info and logout (right side - always visible) --}}
                @auth
                    <ul class="flex gap-3 md:gap-5 items-center m-0 p-0 list-none ml-auto">
                        <li class="text-white text-sm md:text-base font-medium">
                            👤 <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
                        </li>
                        <li>
                            <form method='POST' action='/logout' class="m-0 p-0 inline">
                                @csrf
                                <button type='submit'
                                    class="bg-white/20 text-white px-3 md:px-5 py-2 border-0 rounded cursor-pointer text-xs md:text-sm uppercase font-semibold hover:bg-white/30 transition-colors duration-300 m-0">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                @endauth
            </div>

            {{-- Mobile menu (hidden by default) --}}
            @auth
                <ul id="mobile-nav-menu" class="hidden md:hidden flex-col gap-2 mt-4 m-0 p-0 list-none">
                    <li><a href="/workouts"
                            class="block text-white no-underline px-3 py-2 rounded transition-colors duration-300 font-medium text-base hover:bg-primary-light">Home</a>
                    </li>
                    <li><a href="/profile"
                            class="block text-white no-underline px-3 py-2 rounded transition-colors duration-300 font-medium text-base hover:bg-primary-light">Profile</a>
                    </li>
                    <li><a href="/workouts/about"
                            class="block text-white no-underline px-3 py-2 rounded transition-colors duration-300 font-medium text-base hover:bg-primary-light">About</a>
                    </li>
                    <li><a href="/workouts/create"
                            class="block text-white no-underline px-3 py-2 rounded transition-colors duration-300 font-medium text-base hover:bg-primary-light">Add
                            New Workout</a></li>
                </ul>
            @endauth
        </div>
    </nav>

    {{-- Mobile menu toggle script --}}
    <script>
        document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-nav-menu');
            menu.classList.toggle('hidden');
            menu.classList.toggle('flex');
        });
    </script>

    <main class="bg-light p-3 md:p-4 mx-auto mt-3 md:mt-6 mb-3 rounded-lg shadow-[0_2px_8px_rgba(0,0,0,0.1)] min-h-[calc(100vh-200px)] max-w-[1200px]">
        {{ $slot }}
    </main>

    <footer class="text-center p-1 text-xs text-gray-600">
        &copy; Ainhoa Itza Casero 2025
    </footer>
</body>

</html>