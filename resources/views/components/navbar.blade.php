<nav class="bg-gray-900 text-white shadow-sm">
    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-white hover:text-gray-200">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2 sm:gap-4">
            @auth
                <a
                    href="{{ route('students.index') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}"
                >
                    Students
                </a>

                <a
                    href="{{ route('courses.index') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}"
                >
                    Courses
                </a>

                <form action="{{ url('/logout') }}" method="POST" class="inline">
                    @csrf
                    <button
                        type="submit"
                        class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-red-600 hover:text-white transition cursor-pointer"
                    >
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a
                    href="{{ url('/register') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->is('register') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}"
                >
                    Register
                </a>

                <a
                    href="{{ route('login') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}"
                >
                    Login
                </a>
            @endguest
        </div>
    </div>
</nav>