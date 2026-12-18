
<x-layouts.app>
    <div class="mx-auto max-w-2xl">

        <h1 class="mb-4 text-3xl font-bold text-gray-900">
            Edit Student
        </h1>

        <a
            href="{{ route('students.index') }}"
            class="mb-6 inline-block text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline"
        >
            &larr; Back to Students
        </a>

        <div class="rounded-xl bg-white p-6 shadow-md sm:p-8">
            <x-students.form
                :student="$student"
                :action="route('students.update', $student)"
                method="PUT"
            />
        </div>

    </div>
</x-layouts.app>
