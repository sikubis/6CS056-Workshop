<x-layouts.app title="Edit Student">
    <section class="mx-auto w-full max-w-2xl rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6 lg:p-8">
        <h1 class="mb-6 text-2xl font-bold tracking-tight text-gray-900">Edit Student</h1>

        <form class="space-y-5" action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')
            <x-students.form :student="$student" />
            <div class="flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row">
                <button type="submit" class="inline-flex min-h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-blue-600 text-white hover:bg-blue-700 focus-visible:outline-blue-600">Update Student</button>
                <a href="{{ route('students.show', $student) }}" class="inline-flex min-h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 focus-visible:outline-blue-600">Cancel</a>
            </div>
        </form>
    </section>
</x-layouts.app>
