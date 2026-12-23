@php
    $category = $category ?? null;
    $input = 'mt-1 block w-full rounded border-gray-300 shadow-sm';
@endphp

<div>
    <label class="block text-sm font-medium text-gray-700">Name</label>
    <input type="text" name="name" value="{{ old('name', $category?->name) }}" class="{{ $input }}">
    @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Description (optional)</label>
    <textarea name="description" rows="3" class="{{ $input }}">{{ old('description', $category?->description) }}</textarea>
    @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>