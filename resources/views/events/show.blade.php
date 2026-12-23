<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 py-8">
        <a href="{{ route('events.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Back to events</a>

        <div class="grid md:grid-cols-3 gap-6 mt-4">
            <div class="md:col-span-2 bg-white rounded-lg shadow overflow-hidden">
                @if ($event->poster)
                    <img src="{{ asset('storage/' . $event->poster) }}" alt="{{ $event->title }}" class="w-full max-h-96 object-cover">
                @endif

                <div class="p-6">
                    <span class="text-xs uppercase text-gray-500">{{ $event->category->name }}</span>
                    <h1 class="text-2xl font-bold text-gray-800 mt-1">{{ $event->title }}</h1>
                    <p class="text-gray-700 mt-4 whitespace-pre-line">{{ $event->description }}</p>

                    @if ($event->media_url)
                        @php
                            $youtubeId = null;
                            if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/)([\w-]{11})~', $event->media_url, $m)) {
                                $youtubeId = $m[1];
                            }
                        @endphp

                        <div class="mt-6">
                            <h2 class="font-semibold text-gray-800 mb-2">
                                {{ $event->media_type === 'audio' ? 'Listen' : 'Watch' }}
                            </h2>

                            @if ($youtubeId)
                                <iframe class="w-full aspect-video rounded" src="https://www.youtube.com/embed/{{ $youtubeId }}" allowfullscreen></iframe>
                            @elseif ($event->media_type === 'audio')
                                <audio controls class="w-full"><source src="{{ $event->media_url }}"></audio>
                            @else
                                <video controls class="w-full rounded"><source src="{{ $event->media_url }}"></video>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 h-fit">
                <h2 class="font-semibold text-gray-800 mb-3">Details</h2>
                <p class="text-sm text-gray-700"><strong>Date:</strong> {{ $event->event_date->format('d M Y') }}</p>
                <p class="text-sm text-gray-700">
                    <strong>Time:</strong>
                    {{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }} to {{ \Carbon\Carbon::parse($event->end_time)->format('g:i A') }}
                </p>
                <p class="text-sm text-gray-700"><strong>Venue:</strong> {{ $event->venue }}</p>
                @if ($event->speaker)
                    <p class="text-sm text-gray-700"><strong>Speaker:</strong> {{ $event->speaker }}</p>
                @endif
                <p class="text-sm text-gray-700"><strong>Seats:</strong> {{ $taken }} / {{ $event->capacity }}</p>

                <div class="mt-5">
                    @auth
                        @if ($registration)
                            <p class="text-sm text-green-700 mb-2">You are registered.</p>
                            <form method="POST" action="{{ route('registrations.destroy', $registration) }}" onsubmit="return confirm('Cancel your registration?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full border border-gray-400 text-gray-700 px-4 py-2 rounded hover:bg-gray-100">
                                    Cancel registration
                                </button>
                            </form>
                        @elseif ($taken >= $event->capacity)
                            <p class="text-sm text-red-700">This event is full.</p>
                        @else
                            <form method="POST" action="{{ route('registrations.store', $event) }}">
                                @csrf
                                <button type="submit" class="w-full bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">
                                    Register
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="block text-center bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">
                            Log in to register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-app-layout>