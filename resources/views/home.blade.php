<x-app-layout>
        <div class="bg-green-700 text-white">
        <div class="max-w-7xl mx-auto px-4 py-16">
            <h1 class="text-3xl md:text-4xl font-bold">IIUM Gombak Masjid Activity Manager</h1>
                        <p class="mt-3 max-w-2xl text-white">
                Find lectures, halaqah and community programs at the masjid. Register in one click.
            </p>
            <a href="{{ route('events.index') }}" class="mt-6 inline-block bg-white text-green-800 px-5 py-2 rounded font-medium">
                See all events
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Upcoming events</h2>

        @if ($events->isEmpty())
            <p class="text-gray-600">No upcoming events yet.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($events as $event)
                    @include('events._card', ['event' => $event])
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>