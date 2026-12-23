<div class="bg-white rounded-lg shadow overflow-hidden flex flex-col">
    @if ($event->poster)
        <img src="{{ asset('storage/' . $event->poster) }}" alt="{{ $event->title }}" class="w-full h-44 object-cover">
    @else
        <div class="w-full h-44 bg-gray-200 flex items-center justify-center text-gray-500 text-sm">No poster</div>
    @endif

    <div class="p-4 flex flex-col flex-1">
        <span class="text-xs uppercase text-gray-500">{{ $event->category->name }}</span>
        <h3 class="text-lg font-semibold text-gray-800 mt-1">{{ $event->title }}</h3>
        <p class="text-sm text-gray-600 mt-2">
            {{ $event->event_date->format('d M Y') }}, {{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }}
        </p>
        <p class="text-sm text-gray-600">{{ $event->venue }}</p>

        <div class="mt-auto pt-4">
            <a href="{{ route('events.show', $event) }}" class="block text-center bg-green-700 text-white text-sm px-4 py-2 rounded hover:bg-green-800">
                View details
            </a>
        </div>
    </div>
</div>