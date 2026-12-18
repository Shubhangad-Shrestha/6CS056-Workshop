
<x-layouts.app>
    <h1>Students</h1>

    <x-alert />

    <a href="{{ route('students.create') }}" class="btn">
        Add New Student
    </a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
        >
    </div>

    <br><br>

    <p id="student-error" style="color: red;"></p>

    <table border="1" cellpadding="10" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <tr>
                <td colspan="6">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <br>

    <div>
        <button type="button" id="previous-page" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button type="button" id="next-page" disabled>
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
                <tr>
                    <td>${id}</td>
                    <td>${escapeHTML(student.name)}</td>
                    <td>${escapeHTML(student.email)}</td>
                    <td>${escapeHTML(student.phone)}</td>
                    <td>${escapeHTML(student.age ?? 'N/A')}</td>
                    <td>
                        <a href="${baseUrl}/${id}">View</a>
                        |
                        <a href="${baseUrl}/${id}/edit">Edit</a>
                        |
                        <form action="${baseUrl}/${id}" method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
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
                            <td colspan="6">No students found.</td>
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
