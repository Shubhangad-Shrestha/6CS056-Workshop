
@props(['action'])

<form action="{{ $action }}" method="POST" class="inline">
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 cursor-pointer"
        onclick="return confirm('Are you sure you want to delete this record?')"
    >
        Delete
    </button>
</form>
