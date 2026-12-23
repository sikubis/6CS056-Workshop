<nav aria-label="Main" class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-7xl flex-col items-center gap-3 px-4 py-3 sm:px-6 md:flex-row md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="rounded text-lg font-bold tracking-tight hover:text-blue-200 focus-visible:outline-2 focus-visible:outline-offset-4">Training Institute</a>

        <div class="flex flex-wrap items-center justify-center gap-1 sm:gap-2">
            @guest
                <a href="{{ route('register') }}" @if (request()->routeIs('register')) aria-current="page" @endif
                    class="inline-flex min-h-11 items-center justify-center rounded-md px-3 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white {{ request()->routeIs('register') ? 'bg-blue-600 text-white hover:bg-blue-700' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">Register</a>
                <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif
                    class="inline-flex min-h-11 items-center justify-center rounded-md px-3 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white {{ request()->routeIs('login') ? 'bg-blue-600 text-white hover:bg-blue-700' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">Login</a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}" @if (request()->routeIs('courses.*')) aria-current="page" @endif
                    class="inline-flex min-h-11 items-center justify-center rounded-md px-3 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white hover:bg-blue-700' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">Courses</a>
                <a href="{{ route('students.index') }}" @if (request()->routeIs('students.*')) aria-current="page" @endif
                    class="inline-flex min-h-11 items-center justify-center rounded-md px-3 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white hover:bg-blue-700' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">Students</a>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-md px-3 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white cursor-pointer text-gray-200 hover:bg-gray-800 hover:text-white">
                        Log Out
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
