<x-layout>
    <x-slot:title>
        Authors | BookShelf
    </x-slot:title>

    <h1 class="text-3xl font-bold mb-6">Our Authors</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($authors as $author)
            <div class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-xl font-bold mb-2">
                    <a href="/authors/{{ $author->id }}"
                       class="text-blue-600 hover:underline">
                        {{ $author->name }}
                    </a>
                </h2>

                <p class="text-gray-600">
                    Books: {{ $author->books_count }}
                </p>
            </div>
        @empty
            <p>No authors found.</p>
        @endforelse
    </div>
</x-layout>