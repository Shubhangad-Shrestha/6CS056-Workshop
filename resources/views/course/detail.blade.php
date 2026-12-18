
<x-layouts.app>
    <div class="mx-auto max-w-2xl">

        <h1 class="mb-6 text-3xl font-bold text-gray-900">
            Course Details
        </h1>

        <div class="rounded-xl bg-white p-6 shadow-md sm:p-8">

            <div class="space-y-4">

                <p class="border-b border-gray-100 pb-3">
                    <strong class="text-gray-700">ID:</strong>
                    <span class="text-gray-600">{{ $course->id }}</span>
                </p>

                <p class="border-b border-gray-100 pb-3">
                    <strong class="text-gray-700">Course Name:</strong>
                    <span class="text-gray-600">{{ $course->name }}</span>
                </p>

                <p class="border-b border-gray-100 pb-3">
                    <strong class="text-gray-700">Description:</strong>
                    <span class="text-gray-600">{{ $course->description ?? 'Not provided' }}</span>
                </p>

                <p class="border-b border-gray-100 pb-3">
                    <strong class="text-gray-700">Duration:</strong>
                    <span class="text-gray-600">{{ $course->duration }} weeks</span>
                </p>

                <p class="border-b border-gray-100 pb-3">
                    <strong class="text-gray-700">Fee:</strong>
                    <span class="text-gray-600">{{ $course->fee }}</span>
                </p>

                <p class="border-b border-gray-100 pb-3">
                    <strong class="text-gray-700">Difficulty:</strong>
                    <span class="text-gray-600">{{ $course->difficulty }}</span>
                </p>

                <p>
                    <strong class="text-gray-700">Status:</strong>
                    <span class="text-gray-600">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </p>

            </div>

            <div class="mt-8 flex flex-wrap gap-3">

                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-lg bg-gray-600 px-5 py-2.5 font-medium text-white hover:bg-gray-700"
                >
                    Back to Courses
                </a>

                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 font-medium text-white hover:bg-blue-700"
                >
                    Edit Course
                </a>

            </div>

        </div>

    </div>
</x-layouts.app>
