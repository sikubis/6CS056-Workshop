<nav class="bg-gray-800 text-white px-6 py-4 flex justify-between items-center">
    <a href="{{ url('/') }}" class="font-bold text-lg">Training Institute</a>

    <div class="flex items-center space-x-4">
        @guest
            <a href="{{ route('register') }}" class="hover:underline">Register</a>
            <a href="{{ route('login') }}" class="hover:underline">Login</a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}" class="hover:underline">Courses</a>
            <a href="{{ route('students.index') }}" class="hover:underline">Students</a>

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                    Log Out
                </button>
            </form>
        @endauth
    </div>
</nav>