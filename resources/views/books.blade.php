
<x-layout>

    <x-slot:title>
        Books | BookShelf
    </x-slot:title>
<a href="{{ request()->boolean('available') ? '/books' : '/books?available=1' }}"
   class="inline-block mb-6 bg-green-100 text-green-700 px-4 py-2 rounded-lg">
    {{ request()->boolean('available') ? 'Show all books' : 'Show available only' }}
</a>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
@forelse ($books as $book)

    <a href="/books/{{ $book->id }}">
        <div class="h-full bg-white shadow-md rounded-lg p-6">

            <h2 class="text-xl font-bold mb-2">
                {{ $book->title }}
            </h2>

            <p class="text-gray-600 mb-3">
                Author: {{ $book->authors->name }}
            </p>

            <div class="flex flex-wrap gap-2 mb-4">
                @foreach ($book->genres as $genre)
                    <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full">
                        {{ $genre->name }}
                    </span>
                @endforeach
            </div>

            <p class="font-semibold">
                Price: {{ number_format($book->price, 2) }} JD
            </p>

            @if (!$book->is_available)
                <span class="inline-block bg-red-100 text-red-700 text-xs px-3 py-1 rounded-full mt-3">
                    Not available
                </span>
            @else
                <span class="inline-block bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full mt-3">Available</span>
            @endif

        </div>
    </a>

@empty

            <p class="text-gray-500 col-span-full text-center">
                No books found.
            </p>

        @endforelse

    </div>

    <div class="mt-8">
      {{ $books->appends(request()->query())->links() }}
    </div>

</x-layout>
