
<x-layouts.app>
    <h1>Courses</h1>

    <x-alert />

    <a href="{{ route('courses.create') }}" class="btn">
        Add New Course
    </a>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <br><br>

    <p id="course-error" style="color: red;"></p>

    <table border="1" cellpadding="10" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration (Weeks)</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>{{ $course->fee }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        |
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        |
                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        // Get HTML elements
        const searchInput = document.getElementById('course-search');
        const courseResults = document.getElementById('course-results');
        const courseError = document.getElementById('course-error');

        // Store timeout and request controller
        let searchTimeout;
        let controller = null;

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

        // Create a table row for each course
        function buildTableRow(course) {
            const id = Number(course.id);
            const baseUrl = @json(url('/courses'));

            return `
                <tr>
                    <td>${id}</td>
                    <td>${escapeHTML(course.name)}</td>
                    <td>${escapeHTML(course.duration)}</td>
                    <td>${escapeHTML(course.fee)}</td>
                    <td>${escapeHTML(course.difficulty)}</td>
                    <td>${course.is_active ? 'Active' : 'Inactive'}</td>
                    <td>
                        <a href="${baseUrl}/${id}">View</a>
                        |
                        <a href="${baseUrl}/${id}/edit">Edit</a>
                        |
                        <form action="${baseUrl}/${id}" method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        // Search courses using Fetch API
        async function searchCourses() {

            // Cancel the previous request
            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            // Get the search term
            const searchTerm = searchInput.value;

            // Create URL parameters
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

                // Check whether the request was successful
                if (!response.ok) {
                    throw new Error('Search request failed!');
                }

                // Convert response into JSON
                const courses = await response.json();

                // Display matching courses
                if (courses.length === 0) {
                    courseResults.innerHTML =
                        '<tr><td colspan="7">No courses found.</td></tr>';
                } else {
                    courseResults.innerHTML =
                        courses.map(buildTableRow).join('');
                }

                courseError.textContent = '';

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                courseError.textContent =
                    'Something went wrong while searching. Please try again.';
            }
        }

        // Debounce: wait 300ms after the user stops typing
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                searchCourses();
            }, 300);
        });
    </script>
</x-layouts.app>
