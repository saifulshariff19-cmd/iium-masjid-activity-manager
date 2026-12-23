<x-app-layout>
    <div class="max-w-2xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Edit category</h1>

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="bg-white rounded-lg shadow p-6 space-y-4">
            @csrf
            @method('PUT')
            @include('admin.categories._form')

            <div class="flex items-center gap-4">
                <button type="submit" class="bg-green-700 text-white px-5 py-2 rounded hover:bg-green-800">Update</button>
                <a href="{{ route('admin.categories.index') }}" class="text-gray-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>