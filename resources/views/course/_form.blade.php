@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<x-form-input name="name" label="Name" :value="$course->name" />
<x-form-textarea name="description" label="Description" :value="$course->description" />
<x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$course->duration" />
<x-form-input name="fee" label="Fee" type="number" step="0.01" min="0" :value="$course->fee" />

<div class="min-w-0">
    <label class="mb-1.5 block text-sm font-medium text-gray-800" for="difficulty">Difficulty</label>
    <select class="block min-h-11 w-full min-w-0 rounded-md border border-gray-300 bg-white px-3 py-2 text-base text-gray-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none" id="difficulty" name="difficulty">
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>
                {{ $level }}
            </option>
        @endforeach
    </select>
    @error('difficulty')
        <p class="mt-1.5 text-sm text-red-600" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="flex min-h-11 items-center gap-2">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" class="size-5 cursor-pointer accent-blue-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" id="is_active" name="is_active" value="1"
           @checked(old('is_active', $course->is_active))>
    <label class="cursor-pointer text-sm font-medium text-gray-800" for="is_active">Active</label>
</div>