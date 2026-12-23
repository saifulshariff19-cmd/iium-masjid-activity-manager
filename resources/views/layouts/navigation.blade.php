<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('home') }}" class="font-bold text-lg text-gray-800">Masjid Activity Manager</a>

        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-700">
            <a href="{{ route('home') }}" class="hover:underline">Home</a>
            <a href="{{ route('events.index') }}" class="hover:underline">Events</a>

            @auth
                <a href="{{ route('registrations.index') }}" class="hover:underline">My Registrations</a>

                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.events.index') }}" class="hover:underline">Manage Events</a>
                    <a href="{{ route('admin.categories.index') }}" class="hover:underline">Manage Categories</a>
                @endif

                <a href="{{ route('profile.edit') }}" class="hover:underline">{{ auth()->user()->name }}</a>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:underline">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:underline">Log in</a>
                <a href="{{ route('register') }}" class="hover:underline">Register</a>
            @endauth
        </div>
    </div>
</nav>