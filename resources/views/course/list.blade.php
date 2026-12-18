
<x-layouts.app>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-3xl font-bold text-gray-900">
            Courses
        </h1>

        <a
            href="{{ route('courses.create') }}"
            class="inline-block rounded-lg bg-blue-600 px-5 py-2.5 text-center font-medium text-white hover:bg-blue-700"
        >
            + Add New Course
        </a>
    </div>

    <x-alert />

    <div class="mb-6">
        <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
        >
    </div>

    <p id="course-error" class="mb-4 text-sm text-red-600"></p>

    <div class="overflow-x-auto rounded-xl bg-white shadow-md">
        <table class="w-full min-w-[750px] text-left text-sm">
            <thead class="bg-gray-900 text-white">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Duration (Weeks)</th>
                    <th class="px-4 py-3">Fee</th>
                    <th class="px-4 py-3">Difficulty</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results" class="divide-y divide-gray-200 text-gray-700">
                @forelse ($courses as $course)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $course->id }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                        <td class="px-4 py-3">{{ $course->duration }}</td>
                        <td class="px-4 py-3">{{ $course->fee }}</td>
                        <td class="px-4 py-3">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-600 hover:underline">View</a>
                            |
                            <a href="{{ route('courses.edit', $course) }}" class="font-medium text-green-600 hover:underline">Edit</a>
                            |
                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('course-search');
        const courseResults = document.getElementById('course-results');
        const courseError = document.getElementById('course-error');

        let searchTimeout;
        let controller = null;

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

        function buildTableRow(course) {
            const id = Number(course.id);
            const baseUrl = @json(url('/courses'));

            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">${id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHTML(course.name)}</td>
                    <td class="px-4 py-3">${escapeHTML(course.duration)}</td>
                    <td class="px-4 py-3">${escapeHTML(course.fee)}</td>
                    <td class="px-4 py-3">${escapeHTML(course.difficulty)}</td>
                    <td class="px-4 py-3">${course.is_active ? 'Active' : 'Inactive'}</td>
                    <td class="px-4 py-3">
                        <a href="${baseUrl}/${id}" class="font-medium text-blue-600 hover:underline">View</a>
                        |
                        <a href="${baseUrl}/${id}/edit" class="font-medium text-green-600 hover:underline">Edit</a>
                        |
                        <form action="${baseUrl}/${id}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-medium text-red-600 hover:underline cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        async function searchCourses() {
            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            const searchTerm = searchInput.value;

            const params = new URLSearchParams({
                search: searchTerm
            });

            try {
                const response = await fetch(
                    `{{ route('courses.search') }}?${params}`,
                    {
                        signal: controller.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Search request failed!');
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML =
                        '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
                } else {
                    courseResults.innerHTML =
                        courses.map(buildTableRow).join('');
                }

                courseError.textContent = '';

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                courseError.textContent =
                    'Something went wrong while searching. Please try again.';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                searchCourses();
            }, 300);
        });
    </script>

</x-layouts.app>
