
<x-layouts.app>
    <div class="mx-auto max-w-2xl">

        <h1 class="mb-6 text-3xl font-bold text-gray-900">
            Student Details
        </h1>

        <div class="rounded-xl bg-white p-6 shadow-md sm:p-8">

            <div class="space-y-4">

                <p class="border-b border-gray-100 pb-3">
                    <strong class="text-gray-700">ID:</strong>
                    <span class="text-gray-600">{{ $student->id }}</span>
                </p>

                <p class="border-b border-gray-100 pb-3">
                    <strong class="text-gray-700">Name:</strong>
                    <span class="text-gray-600">{{ $student->name }}</span>
                </p>

                <p class="border-b border-gray-100 pb-3">
                    <strong class="text-gray-700">Email:</strong>
                    <span class="text-gray-600">{{ $student->email }}</span>
                </p>

                <p class="border-b border-gray-100 pb-3">
                    <strong class="text-gray-700">Phone:</strong>
                    <span class="text-gray-600">{{ $student->phone }}</span>
                </p>

                <p class="border-b border-gray-100 pb-3">
                    <strong class="text-gray-700">Address:</strong>
                    <span class="text-gray-600">{{ $student->address ?? 'Not provided' }}</span>
                </p>

                <p class="border-b border-gray-100 pb-3">
                    <strong class="text-gray-700">Date of Birth:</strong>
                    <span class="text-gray-600">
                        {{ $student->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}
                    </span>
                </p>

                <p>
                    <strong class="text-gray-700">Age:</strong>
                    <span class="text-gray-600">{{ $student->age ?? 'Not available' }}</span>
                </p>

            </div>

            <div class="mt-8 flex flex-wrap gap-3">

                <a
                    href="{{ route('students.index') }}"
                    class="rounded-lg bg-gray-600 px-5 py-2.5 font-medium text-white hover:bg-gray-700"
                >
                    Back to Students
                </a>

                <a
                    href="{{ route('students.edit', $student) }}"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 font-medium text-white hover:bg-blue-700"
                >
                    Edit Student
                </a>

            </div>

        </div>

    </div>
</x-layouts.app>
