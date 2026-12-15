<x-layout>
    <h1 class="text-3xl font-bold mb-4">{{ $book->title }}</h1>
    <p>
    Author:
    <a href="/authors/{{ $book->authors->id }}">
        {{ $book->authors->name }}
    </a>
</p>
    <p>Description: {{ $book->description }}</p>

<p>Pages: {{ $book->pages }}</p>

<p>Price: {{ number_format($book->price, 2) }} JD</p>

<p>Published Year: {{ $book->published_year }}</p>

<p>
    Availability:
    {{ $book->is_available ? 'Available' : 'Not available' }}
</p>
<h2 class="font-bold text-xl mt-5 mb-2">Genres</h2>

@foreach ($book->genres as $genre)
    <a href="/genres/{{ $genre->id }}"
       class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full">
        {{ $genre->name }}
    </a>
@endforeach
<h2 class="font-bold text-xl mt-5 mb-2">Reviews</h2>

@forelse ($book->reviews as $review)

    <div class="border-b py-3">
        <p>{{ $review->reviewer_name }}</p>
        <p>{{ $review->comment }}</p>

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

@if ($book->reviews->isNotEmpty())
<p>
    Average Rating:
    {{ number_format($book->reviews->avg('rating'), 1) }}
</p>

@endif
</x-layout>