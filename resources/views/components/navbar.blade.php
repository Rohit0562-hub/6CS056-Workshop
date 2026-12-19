
<nav class="bg-gray-900 text-white px-4 py-4">
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 max-w-7xl mx-auto">

        <a href="{{ url('/') }}" class="text-2xl font-bold">
            Training Institue
        </a>

        <div class="flex flex-col md:flex-row items-center gap-2 md:gap-4 w-full md:w-auto">

            @auth
                <a href="{{ route('students.index') }}"
                    class="px-4 py-2 rounded-md hover:bg-gray-700 transition {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                    class="px-4 py-2 rounded-md hover:bg-gray-700 transition {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                    Courses
                </a>

                <span class="px-4 py-2 text-gray-300">
                    Welcome {{ auth()->user()->name }}
                </span>

                <form action="{{ route('users.logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                        class="px-4 py-2 rounded-md text-gray-300 hover:bg-red-600 hover:text-white transition">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}"
                    class="px-4 py-2 rounded-md text-gray-300 hover:bg-gray-700 hover:text-white transition">
                    Login
                </a>

                <a href="{{ route('users.register') }}"
                    class="px-4 py-2 rounded-md text-gray-300 hover:bg-gray-700 hover:text-white transition">
                    Register
                </a>
            @endguest

        </div>
    </div>
</nav>
