<x-layouts.app title="Courses">
    <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Find a course and review its duration, fee and difficulty.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="w-full sm:w-auto inline-flex min-h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-blue-600 text-white hover:bg-blue-700 focus-visible:outline-blue-600">Create Course</a>
    </header>

    <div class="min-w-0 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4 sm:px-6 sm:py-5">
            <label class="mb-1.5 block text-sm font-medium text-gray-800" for="course-search">Search Courses</label>
            <input
                type="search"
                class="block min-h-11 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-base shadow-sm placeholder:text-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none sm:max-w-md"
                id="course-search"
                placeholder="Search by course name..."
            >
        </div>

        <div class="overflow-x-auto focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-blue-600" role="region" aria-label="Courses table" tabindex="0">
            <table class="w-full min-w-[760px] text-left text-sm text-gray-700">
                <thead class="border-b border-gray-200 bg-gray-50 text-gray-600">
                    <tr>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold first:pl-6 last:pr-6">ID</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold first:pl-6 last:pr-6">Name</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold first:pl-6 last:pr-6">Duration</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold first:pl-6 last:pr-6">Fee</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold first:pl-6 last:pr-6">Difficulty</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold first:pl-6 last:pr-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 [&>tr]:transition-colors [&>tr:hover]:bg-blue-50/50
                        [&_td]:px-4 [&_td]:py-3 [&_td:first-child]:pl-6 [&_td:last-child]:pr-6
                        [&_td:nth-child(2)]:font-medium [&_td:nth-child(2)]:text-gray-900
                        [&_td:nth-child(4)]:whitespace-nowrap [&_td:nth-child(4)]:tabular-nums
                        [&_td[colspan]]:py-8 [&_td[colspan]]:text-center [&_td[colspan]]:text-gray-500"
                       id="course-results">
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->name }}</td>
                            <td>{{ $course->duration }}</td>
                            <td>Rs. {{ number_format($course->fee, 2) }}</td>
                            <td>{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap">
                                <a href="{{ route('courses.show', $course->id) }}" class="inline-flex min-h-11 items-center rounded-md px-3 text-sm font-semibold text-blue-700 hover:bg-blue-50 focus-visible:outline-2">View</a>
                                <a href="{{ route('courses.edit', $course->id) }}" class="inline-flex min-h-11 items-center rounded-md px-3 text-sm font-semibold text-blue-700 hover:bg-blue-50 focus-visible:outline-2">Edit</a>
                                <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="inline-form inline-flex" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex min-h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 focus-visible:outline-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let searchController = null;

        async function searchCourses(search) {
            if (searchController) {
                searchController.abort();
            }

            searchController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`/courses/search?${params.toString()}`, {
                    signal: searchController.signal
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="6">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses.map(course => buildTableRow(course)).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Error fetching courses:', error);
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="6">Failed to load courses. Please try again.</td>
                    </tr>
                `;
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${course.name}</td>
                    <td>${course.duration}</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td>${course.difficulty}</td>
                    <td class="whitespace-nowrap">
                        <a href="/courses/${course.id}" class="inline-flex min-h-11 items-center rounded-md px-3 text-sm font-semibold text-blue-700 hover:bg-blue-50 focus-visible:outline-2">View</a>
                        <a href="/courses/${course.id}/edit" class="inline-flex min-h-11 items-center rounded-md px-3 text-sm font-semibold text-blue-700 hover:bg-blue-50 focus-visible:outline-2">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline-form inline-flex" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex min-h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 focus-visible:outline-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>