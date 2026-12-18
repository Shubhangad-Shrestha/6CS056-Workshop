
@props([
    'student' => null,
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
        label="Full Name"
        :value="$student?->name ?? ''"
    />

    <x-form-input
        name="email"
        label="Email Address"
        type="email"
        :value="$student?->email ?? ''"
    />

    <x-form-input
        name="phone"
        label="Phone Number"
        :value="$student?->phone ?? ''"
    />

    <x-form-input
        name="date_of_birth"
        label="Date of Birth"
        type="date"
        :value="$student?->date_of_birth?->format('Y-m-d') ?? ''"
    />

    <x-form-textarea
        name="address"
        label="Address"
        :value="$student?->address ?? ''"
    />

    
<button
    type="submit"
    class="rounded-lg bg-blue-600 px-5 py-2.5 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer"
>
    {{ $student ? 'Update Student' : 'Create Student' }}
</button>

</form>
