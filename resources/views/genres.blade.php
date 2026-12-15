<x-layout>
    <x-slot:title>
        Genres | BookShelf
    </x-slot:title>

    <h1 class="text-3xl font-bold mb-6">Explore Genres</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($genres as $genre)
            <div class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-xl font-bold">
                    <a href="/genres/{{ $genre->id }}"
                       class="text-blue-600 hover:underline">
                        {{ $genre->name }}
                    </a>
                </h2>
            </div>
        @empty
            <p>No genres found.</p>
        @endforelse
    </div>
</x-layout>