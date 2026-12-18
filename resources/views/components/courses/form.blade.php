@props([
    'course' => null,
    'action',
    'method' => 'POST',
])

<form action="{{ $action }}" method="POST">
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    <x-alert />

    <x-form-input
        name="name"
        label="Course Name"
        :value="$course?->name ?? ''"
    />

    <x-form-textarea
        name="description"
        label="Description"
        :value="$course?->description ?? ''"
    />

    <x-form-input
        name="duration"
        label="Duration (Weeks)"
        type="number"
        :value="$course?->duration ?? ''"
    />

    <x-form-input
        name="fee"
        label="Fee"
        type="number"
        :value="$course?->fee ?? ''"
    />

    
<div class="mb-4">
    <label
        for="difficulty"
        class="mb-1 block text-sm font-medium text-gray-700"
    >
        Difficulty
    </label>

    <select
        name="difficulty"
        id="difficulty"
        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
    >
        <option value="">Select Difficulty</option>

        <option value="Easy" {{ old('difficulty', $course?->difficulty) === 'Easy' ? 'selected' : '' }}>
            Easy
        </option>

        <option value="Medium" {{ old('difficulty', $course?->difficulty) === 'Medium' ? 'selected' : '' }}>
            Medium
        </option>

        <option value="Hard" {{ old('difficulty', $course?->difficulty) === 'Hard' ? 'selected' : '' }}>
            Hard
        </option>
    </select>

    @error('difficulty')
        <small class="mt-1 block text-sm text-red-600">
            {{ $message }}
        </small>
    @enderror
</div>


    
<div class="mb-4">
    <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
        <input
            type="hidden"
            name="is_active"
            value="0"
        >

        <input
            type="checkbox"
            name="is_active"
            value="1"
            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
            {{ old('is_active', $course?->is_active ?? true) ? 'checked' : '' }}
        >

        Active
    </label>
</div>


    
<button
    type="submit"
    class="rounded-lg bg-blue-600 px-5 py-2.5 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer"
>
    {{ $course ? 'Update Course' : 'Save Course' }}
</button>

</form>