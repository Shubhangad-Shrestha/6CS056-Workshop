
<nav class="bg-gray-900 text-white px-4 py-4">
    <div class="max-w-7xl mx-auto flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <div>
            <a href="/" class="text-xl font-bold hover:text-blue-300">
                Training Institute
            </a>
        </div>

        <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-4">

            @guest
                <a
                    href="{{ route('register') }}"
                    class="px-3 py-2 rounded hover:bg-gray-700"
                >
                    Register
                </a>

                <a
                    href="{{ route('login') }}"
                    class="px-3 py-2 rounded hover:bg-gray-700"
                >
                    Login
                </a>
            @endguest

            @auth
                <a
                    href="{{ route('students.index') }}"
                    class="px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}"
                >
                    Students
                </a>

                <a
                    href="{{ route('courses.index') }}"
                    class="px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}"
                >
                    Courses
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="px-3 py-2 rounded hover:bg-red-700 cursor-pointer"
                    >
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
