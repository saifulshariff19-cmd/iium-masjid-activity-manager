<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Events</h1>

        <form method="GET" action="{{ route('events.index') }}" class="flex flex-wrap gap-3 mb-6">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title or speaker"
                   class="rounded border-gray-300 shadow-sm w-full sm:w-64">

            <select name="category" class="rounded border-gray-300 shadow-sm">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">Search</button>
            <a href="{{ route('events.index') }}" class="px-4 py-2 text-gray-600 hover:underline">Clear</a>
        </form>

        @if ($events->isEmpty())
            <p class="text-gray-600">No events found.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($events as $event)
                    @include('events._card', ['event' => $event])
                @endforeach
            </div>

            <div class="mt-6">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</x-app-layout>