
<x-layouts.app>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-3xl font-bold text-gray-900">
            Students
        </h1>

        <a
            href="{{ route('students.create') }}"
            class="inline-block rounded-lg bg-blue-600 px-5 py-2.5 text-center font-medium text-white hover:bg-blue-700"
        >
            + Add New Student
        </a>
    </div>

    <x-alert />

    <div class="mb-6">
        <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
        >
    </div>

    <p id="student-error" class="mb-4 text-sm text-red-600"></p>

    <div class="overflow-x-auto rounded-xl bg-white shadow-md">
        <table class="w-full min-w-[750px] text-left text-sm">
            <thead class="bg-gray-900 text-white">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Age</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body" class="divide-y divide-gray-200 text-gray-700">
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                        Loading students...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex flex-wrap items-center justify-center gap-4">
        <button
            type="button"
            id="previous-page"
            disabled
            class="rounded-lg bg-gray-600 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700 disabled:cursor-not-allowed disabled:opacity-40"
        >
            Previous
        </button>

        <span id="student-page" class="text-sm font-medium text-gray-700">
            Page 1
        </span>

        <button
            type="button"
            id="next-page"
            disabled
            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-40"
        >
            Next
        </button>
    </div>

    <script>
        // Get HTML elements
        const searchInput = document.getElementById('student-search');
        const studentTableBody = document.getElementById('student-table-body');
        const studentError = document.getElementById('student-error');

        const previousButton = document.getElementById('previous-page');
        const nextButton = document.getElementById('next-page');
        const pageLabel = document.getElementById('student-page');

        // Pagination variables
        let currentStudentPage = 1;
        let lastStudentPage = 1;

        // Search variables
        let searchTimeout;
        let studentController = null;

        // Escape values before inserting them into HTML
        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        // Build a table row for each student
        function buildStudentRow(student) {
            const id = Number(student.id);
            const baseUrl = @json(url('/students'));

            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">${id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHTML(student.name)}</td>
                    <td class="px-4 py-3">${escapeHTML(student.email)}</td>
                    <td class="px-4 py-3">${escapeHTML(student.phone)}</td>
                    <td class="px-4 py-3">${escapeHTML(student.age ?? 'N/A')}</td>
                    <td class="px-4 py-3">
                        <a href="${baseUrl}/${id}" class="font-medium text-blue-600 hover:underline">View</a>
                        |
                        <a href="${baseUrl}/${id}/edit" class="font-medium text-green-600 hover:underline">Edit</a>
                        |
                        <form action="${baseUrl}/${id}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-medium text-red-600 hover:underline cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        // Update Previous and Next buttons
        function updateStudentPagination() {
            pageLabel.textContent = `Page ${currentStudentPage}`;

            previousButton.disabled = currentStudentPage <= 1;

            nextButton.disabled = currentStudentPage >= lastStudentPage;
        }

        // Load students using Fetch API
        async function loadStudents(page = 1) {

            // Cancel previous request
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            // Get search term
            const searchTerm = searchInput.value;

            // Create URL parameters
            const params = new URLSearchParams({
                search: searchTerm,
                page: page
            });

            try {
                const response = await fetch(
                    `{{ route('students.data') }}?${params}`,
                    {
                        signal: studentController.signal
                    }
                );

                // Check response status
                if (!response.ok) {
                    throw new Error('Failed to load students!');
                }

                // Convert response into JSON
                const data = await response.json();

                // Update pagination information
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Display students
                if (data.students.length === 0) {
                    studentTableBody.innerHTML = `
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                No students found.
                            </td>
                        </tr>
                    `;
                } else {
                    studentTableBody.innerHTML =
                        data.students.map(buildStudentRow).join('');
                }

                // Update pagination buttons
                updateStudentPagination();

                studentError.textContent = '';

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                studentError.textContent =
                    'Something went wrong while loading students. Please try again.';
            }
        }

        // Search students after user stops typing
        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });

        // Previous page button
        previousButton.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Next page button
        nextButton.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Load first page when the page opens
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });
    </script>

</x-layouts.app>
