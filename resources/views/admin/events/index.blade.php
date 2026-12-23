<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold text-gray-800">Manage Events</h1>
            <a href="{{ route('admin.events.create') }}" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">
                Add event
            </a>
        </div>

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b text-gray-600">
                    <tr>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Capacity</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr class="border-b">
                            <td class="px-4 py-3">{{ $event->title }}</td>
                            <td class="px-4 py-3">{{ $event->category->name }}</td>
                            <td class="px-4 py-3">{{ $event->event_date->format('d M Y') }}</td>
                            <td class="px-4 py-3">{{ $event->capacity }}</td>
                            <td class="px-4 py-3 flex gap-3">
                                <a href="{{ route('events.show', $event) }}" class="underline">View</a>
                                <a href="{{ route('admin.events.edit', $event) }}" class="underline">Edit</a>
                                <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Delete this event?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-700 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-gray-600">No events yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $events->links() }}
        </div>
    </div>
</x-app-layout>