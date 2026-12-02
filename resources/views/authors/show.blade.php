<x-layout>
    <h2>Books by {{ $author->name }}</h2>

@forelse ($books as $book)
    <div>
        <a href="/books/{{ $book->id }}">
            {{ $book->title }}
        </a>
    </div>
@empty
    <p>This author has no books yet.</p>
@endforelse

{{ $books->links() }}
</x-layout>