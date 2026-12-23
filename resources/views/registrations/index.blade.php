<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">My Registrations</h1>

        @if ($registrations->isEmpty())
            <p class="text-gray-600">
                You have not registered for any event.
                <a href="{{ route('events.index') }}" class="underline">Browse events</a>
            </p>
        @else
            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="min-w-full text-sm text-left">
                    <thead class="border-b text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Event</th>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Venue</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($registrations as $registration)
                            <tr class="border-b">
                                <td class="px-4 py-3">
                                    <a href="{{ route('events.show', $registration->event) }}" class="underline">
                                        {{ $registration->event->title }}
                                    </a>
                                </td>
                                <td class="px-4 py-3">{{ $registration->event->event_date->format('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $registration->event->venue }}</td>
                                <td class="px-4 py-3">{{ ucfirst($registration->status) }}</td>
                                <td class="px-4 py-3">
                                    @if ($registration->status === 'registered')
                                        <form method="POST" action="{{ route('registrations.destroy', $registration) }}" onsubmit="return confirm('Cancel your registration?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-700 hover:underline">Cancel</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>