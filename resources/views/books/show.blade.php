<x-layout>
    <h1>{{ $book->title }}</h1>
    <p>
    Author:
    <a href="/authors/{{ $book->authors->id }}">
        {{ $book->authors->name }}
    </a>
</p>
    <p>Description: {{ $book->description }}</p>

<p>Pages: {{ $book->pages }}</p>

<p>Price: {{ $book->price }} JD</p>

<p>Published Year: {{ $book->published_year }}</p>

<p>
    Availability:
    {{ $book->is_available ? 'Available' : 'Not available' }}
</p>
<h2>Genres</h2>

@foreach ($book->genres as $genre)
    <span>{{ $genre->name }}</span>
@endforeach
<h2>Reviews</h2>

@forelse ($book->reviews as $review)

    <div>
        <p>{{ $review->author }}</p>
        <p>{{ $review->content }}</p>

        <p>
            Rating:
            @for ($i = 1; $i <= 5; $i++)
                {{ $i <= $review->rating ? '★' : '☆' }}
            @endfor
        </p>
    </div>

@empty
    <p>No reviews yet.</p>
@endforelse

<p>
    Average Rating:
    {{ number_format($book->reviews->avg('rating'), 1) }}
</p>
<h2>More books by this author</h2>

@forelse ($otherBooks as $otherBook)
    <div>
        <a href="/books/{{ $otherBook->id }}">
            {{ $otherBook->title }}
        </a>
    </div>
@empty
    <p>No other books by this author.</p>
@endforelse
</x-layout>