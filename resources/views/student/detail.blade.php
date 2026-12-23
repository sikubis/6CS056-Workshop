<x-layouts.app title="Student Details">
    <section class="mx-auto w-full max-w-3xl rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6 lg:p-8">
        <h1 class="border-b border-gray-200 pb-5 text-2xl font-bold tracking-tight text-gray-900">Student Details</h1>

        <dl class="mt-6 grid grid-cols-1 gap-x-8 gap-y-5 md:grid-cols-2">
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 wrap-anywhere text-lg font-semibold text-gray-900">{{ $student->name }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 wrap-anywhere text-base font-medium text-gray-900">{{ $student->id }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="mt-1 wrap-anywhere text-base font-medium text-gray-900">{{ $student->email }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                <dd class="mt-1 wrap-anywhere text-base font-medium text-gray-900">{{ $student->phone }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                <dd class="mt-1 wrap-anywhere text-base font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</dd>
            </div>
            <div class="min-w-0">
                <dt class="text-sm font-medium text-gray-500">Age</dt>
                <dd class="mt-1 wrap-anywhere text-base font-medium text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>
            <div class="min-w-0 md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Address</dt>
                <dd class="mt-1 wrap-anywhere text-base font-medium text-gray-900">{{ $student->address ?? 'Not available' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}" class="inline-flex min-h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-blue-600 text-white hover:bg-blue-700 focus-visible:outline-blue-600">Edit Student</a>
            <a href="{{ route('students.index') }}" class="inline-flex min-h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 focus-visible:outline-blue-600">Back to Students</a>
        </div>
    </section>
</x-layouts.app>
