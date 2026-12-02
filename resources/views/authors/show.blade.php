<x-layout>
    <h1>{{ $author->name }}</h1>
    <p>Country: {{ $author->country }}</p>

<p>Bio: {{ $author->bio }}</p>

<h2>Books by {{ $author->name }}</h2>

@forelse ($author->books as $book)
    <div>
        <a href="/books/{{ $book->id }}">
            {{ $book->title }}
        </a>
    </div>
@empty
    <p>This author has no books yet.</p>
@endforelse
</x-layout>