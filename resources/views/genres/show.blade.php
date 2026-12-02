<x-layout>
    <h2>genres by {{ $genre->name }}</h2>

@forelse ($books as $book)
    <div>
        <a href="/books/{{ $book->id }}">
            {{ $book->title }}
        </a>
    </div>
@empty
    <p>This genre has no books yet.</p>
@endforelse

{{ $books->links() }}
</x-layout>