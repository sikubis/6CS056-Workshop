@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="min-w-0">
    <label class="mb-1.5 block text-sm font-medium text-gray-800" for="{{ $name }}">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
           value="{{ old($name, $value) }}" {{ $attributes->class(['block min-h-11 w-full min-w-0 rounded-md border border-gray-300 bg-white px-3 py-2 text-base text-gray-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none']) }}>
    @error($name)
        <p class="mt-1.5 text-sm text-red-600" role="alert">{{ $message }}</p>
    @enderror
</div>