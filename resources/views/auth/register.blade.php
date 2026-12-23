<x-layouts.app title="Register">
    <div class="mx-auto my-auto w-full max-w-md rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-bold tracking-tight text-gray-900">Register</h1>

        @if ($errors->any())
            <div role="alert" class="mb-5 rounded-md border border-red-200 bg-red-50 p-3 text-red-700">
                <ul class="space-y-1 text-sm wrap-anywhere">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">
                <label for="name" class="mb-1.5 block text-sm font-medium text-gray-800">Name</label>
                <input type="text" name="name" id="name" autocomplete="name" value="{{ old('name') }}" required
                    class="block min-h-11 w-full min-w-0 rounded-md border border-gray-300 bg-white px-3 py-2 text-base text-gray-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">
            </div>

            <div class="mb-4">
                <label for="email" class="mb-1.5 block text-sm font-medium text-gray-800">Email</label>
                <input type="email" name="email" id="email" autocomplete="email" value="{{ old('email') }}" required
                    class="block min-h-11 w-full min-w-0 rounded-md border border-gray-300 bg-white px-3 py-2 text-base text-gray-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">
            </div>

            <div class="mb-4">
                <label for="password" class="mb-1.5 block text-sm font-medium text-gray-800">Password</label>
                <input type="password" name="password" id="password" aria-describedby="password-hint" autocomplete="new-password" required
                    class="block min-h-11 w-full min-w-0 rounded-md border border-gray-300 bg-white px-3 py-2 text-base text-gray-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">
                <p id="password-hint" class="mt-1.5 text-sm text-gray-600">Use at least 8 characters.</p>
            </div>

            <div class="mb-6">
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-800">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" required
                    class="block min-h-11 w-full min-w-0 rounded-md border border-gray-300 bg-white px-3 py-2 text-base text-gray-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">
            </div>

            <button type="submit" class="w-full inline-flex min-h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-blue-600 text-white hover:bg-blue-700 focus-visible:outline-blue-600">
                Register
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already have an account? <a href="{{ route('login') }}" class="rounded font-semibold text-blue-700 underline underline-offset-4 hover:text-blue-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Login</a>
        </p>
    </div>
</x-layouts.app>