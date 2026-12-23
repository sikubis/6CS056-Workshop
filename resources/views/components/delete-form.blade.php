@props(['action'])

<form action="{{ $action }}" method="POST" class="inline-form inline-flex"
      onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="inline-flex min-h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-md px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 focus-visible:outline-red-600">Delete</button>
</form>