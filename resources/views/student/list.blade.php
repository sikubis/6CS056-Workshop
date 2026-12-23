<x-layouts.app title="Students">
    <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Find a student to view or update their contact details.</p>
        </div>
        <a href="{{ route('students.create') }}" class="w-full sm:w-auto inline-flex min-h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-blue-600 text-white hover:bg-blue-700 focus-visible:outline-blue-600">Create Student</a>
    </header>

    <div class="min-w-0 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4 sm:px-6 sm:py-5">
            <label class="mb-1.5 block text-sm font-medium text-gray-800" for="student-search">Search Students</label>
            <input
                type="search"
                class="block min-h-11 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-base shadow-sm placeholder:text-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none sm:max-w-md"
                id="student-search"
                placeholder="Search students..."
            >
        </div>

        <div class="overflow-x-auto focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-blue-600" role="region" aria-label="Students table" tabindex="0">
            <table class="w-full min-w-[680px] text-left text-sm text-gray-700">
                <thead class="border-b border-gray-200 bg-gray-50 text-gray-600">
                    <tr>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold first:pl-6 last:pr-6">ID</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold first:pl-6 last:pr-6">Name</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold first:pl-6 last:pr-6">Email</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold first:pl-6 last:pr-6">Phone</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold first:pl-6 last:pr-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 [&>tr]:transition-colors [&>tr:hover]:bg-blue-50/50
                        [&_td]:px-4 [&_td]:py-3 [&_td:first-child]:pl-6 [&_td:last-child]:pr-6
                        [&_td:nth-child(2)]:font-medium [&_td:nth-child(2)]:text-gray-900
                        [&_td:nth-child(4)]:whitespace-nowrap [&_td:nth-child(4)]:tabular-nums
                        [&_td[colspan]]:py-8 [&_td[colspan]]:text-center [&_td[colspan]]:text-gray-500"
                       id="student-table-body">
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex flex-wrap items-center justify-center gap-2 border-t border-gray-200 p-3 sm:justify-end sm:gap-4 sm:px-6 sm:py-4">
            <button
                type="button"
                id="student-previous"
                class="inline-flex min-h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 focus-visible:outline-blue-600 disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-white"
                disabled
            >
                Previous
            </button>
            <span id="student-page" aria-live="polite" class="text-sm font-medium tabular-nums text-gray-700">
                Page 1
            </span>
            <button
                type="button"
                id="student-next"
                class="inline-flex min-h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 focus-visible:outline-blue-600 disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-white"
            >
                Next
            </button>
        </div>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearchInput = document.querySelector('#student-search');
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const search = studentSearchInput.value.trim();
            const params = new URLSearchParams({ page });

            if (search) {
                params.append('search', search);
            }

            try {
                const response = await fetch(`/students/data?${params.toString()}`, {
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Error loading students:', error);
                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5">Failed to load students. Please try again.</td>
                    </tr>
                `;
            }
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${student.name}</td>
                        <td>${student.email}</td>
                        <td>${student.phone}</td>
                        <td class="whitespace-nowrap">
                            <a href="/students/${student.id}" class="inline-flex min-h-11 items-center rounded-md px-3 text-sm font-semibold text-blue-700 hover:bg-blue-50 focus-visible:outline-2">View</a>
                            <a href="/students/${student.id}/edit" class="inline-flex min-h-11 items-center rounded-md px-3 text-sm font-semibold text-blue-700 hover:bg-blue-50 focus-visible:outline-2">Edit</a>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        nextButton.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        previousButton.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>