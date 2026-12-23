<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Edit event</h1>

        <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data" class="bg-white rounded-lg shadow p-6 space-y-4">
            @csrf
            @method('PUT')
            @include('admin.events._form')

            <div class="flex items-center gap-4">
                <button type="submit" class="bg-green-700 text-white px-5 py-2 rounded hover:bg-green-800">Update</button>
                <a href="{{ route('admin.events.index') }}" class="text-gray-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>