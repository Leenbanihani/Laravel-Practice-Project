<x-layout>
    <h1>Our Authors</h1>

    @foreach ($authors as $author)
        <div>
            <h2>{{ $author->name }}</h2>
            <p>Books: {{ $author->books_count }}</p>
        </div>
    @endforeach
</x-layout>