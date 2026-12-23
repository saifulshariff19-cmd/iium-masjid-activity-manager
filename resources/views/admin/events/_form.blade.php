@php
    $event = $event ?? null;
    $input = 'mt-1 block w-full rounded border-gray-300 shadow-sm';
@endphp

<div>
    <label class="block text-sm font-medium text-gray-700">Category</label>
    <select name="category_id" class="{{ $input }}">
        <option value="">Choose category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $event?->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Title</label>
    <input type="text" name="title" value="{{ old('title', $event?->title) }}" class="{{ $input }}">
    @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Description</label>
    <textarea name="description" rows="4" class="{{ $input }}">{{ old('description', $event?->description) }}</textarea>
    @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Speaker (optional)</label>
    <input type="text" name="speaker" value="{{ old('speaker', $event?->speaker) }}" class="{{ $input }}">
    @error('speaker') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Venue</label>
    <input type="text" name="venue" value="{{ old('venue', $event?->venue) }}" class="{{ $input }}">
    @error('venue') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div class="grid sm:grid-cols-3 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Date</label>
        <input type="date" name="event_date" value="{{ old('event_date', $event?->event_date?->format('Y-m-d')) }}" class="{{ $input }}">
        @error('event_date') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Start time</label>
        <input type="time" name="start_time" value="{{ old('start_time', $event ? substr($event->start_time, 0, 5) : '') }}" class="{{ $input }}">
        @error('start_time') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">End time</label>
        <input type="time" name="end_time" value="{{ old('end_time', $event ? substr($event->end_time, 0, 5) : '') }}" class="{{ $input }}">
        @error('end_time') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Capacity</label>
    <input type="number" name="capacity" min="1" value="{{ old('capacity', $event?->capacity ?? 50) }}" class="{{ $input }}">
    @error('capacity') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Poster image (optional, max 2 MB)</label>
    @if ($event?->poster)
        <img src="{{ asset('storage/' . $event->poster) }}" alt="Current poster" class="h-28 rounded mb-2">
    @endif
    <input type="file" name="poster" accept="image/*" class="mt-1 block w-full text-sm">
    @error('poster') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Media type (optional)</label>
        <select name="media_type" class="{{ $input }}">
            <option value="">None</option>
            <option value="audio" @selected(old('media_type', $event?->media_type) === 'audio')>Audio</option>
            <option value="video" @selected(old('media_type', $event?->media_type) === 'video')>Video</option>
        </select>
        @error('media_type') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Media link (optional)</label>
        <input type="url" name="media_url" value="{{ old('media_url', $event?->media_url) }}" placeholder="https://..." class="{{ $input }}">
        @error('media_url') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
</div>