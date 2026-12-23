<x-layouts.app title="Course Details">
    <section class="mx-auto w-full max-w-3xl rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6 lg:p-8">
        <h1 class="border-b border-gray-200 pb-5 text-2xl font-bold tracking-tight text-gray-900">Course Details</h1>

        <dl class="mt-6 grid grid-cols-1 gap-x-8 gap-y-5 md:grid-cols-2">
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 wrap-anywhere text-lg font-semibold text-gray-900">{{ $course->name }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 wrap-anywhere text-base font-medium text-gray-900">{{ $course->id }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 wrap-anywhere text-base font-medium text-gray-900">{{ $course->duration }} weeks</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 wrap-anywhere text-base font-medium text-gray-900">Rs. {{ number_format($course->fee, 2) }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                <dd class="mt-1 wrap-anywhere text-base font-medium text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Active</dt>
                <dd class="mt-1 wrap-anywhere text-base font-medium text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
            <div class="min-w-0 md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 wrap-anywhere text-base font-medium text-gray-900">{{ $course->description ?? 'Not available' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}" class="inline-flex min-h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-blue-600 text-white hover:bg-blue-700 focus-visible:outline-blue-600">Edit Course</a>
            <a href="{{ route('courses.index') }}" class="inline-flex min-h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 focus-visible:outline-blue-600">Back to Courses</a>
        </div>
    </section>
</x-layouts.app>
