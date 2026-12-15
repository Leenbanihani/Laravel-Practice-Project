<x-layout>
    <h2 class="text-2xl font-bold mb-4">Books by {{ $author->name }}</h2>

@forelse ($books as $book)
    <div>
        <a class="text-blue-700 underline" href="/books/{{ $book->id }}">
            {{ $book->title }}
        </a>
    </div>
@empty
    <p>This author has no books yet.</p>
@endforelse

{{ $books->links() }}
</x-layout>