<?php

use App\Models\books;
use App\Models\reviews;
use App\Models\genres;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('links to the catalog and explains empty lists', function () {
    $this->get('/authors')->assertOk()->assertSee('href="/books"', false)->assertSeeText('No authors found.');
    $this->get('/genres')->assertOk()->assertSeeText('No genres found.');
});

it('shows review text and hides averages for unrated books', function () {
    $book = books::factory()->create();
    $url = '/books/'.$book->id;
    $this->get($url)->assertOk()->assertSeeText('No reviews yet.')->assertDontSeeText('Average Rating:');
    reviews::factory()->create([
        'book_id' => $book->id,
        'reviewer_name' => 'Test Reader',
        'comment' => 'A memorable ending.',
        'rating' => 4,
    ]);
    $this->get($url)->assertOk()->assertSeeText('Test Reader')->assertSeeText('A memorable ending.')->assertSeeText('4.0');
});

it('filters unavailable titles and keeps the filter when paging', function () {
    books::factory()->count(13)->create(['is_available' => true]);
    books::factory()->create(['title' => 'Unavailable sample', 'is_available' => false]);
    $this->get('/books?available=1')->assertOk()->assertSeeText('Show all books')
        ->assertViewHas('books', fn ($items) => str_contains($items->url(2), 'available=1'))->assertDontSeeText('Unavailable sample');
    $this->get('/books?available=1&page=2')->assertOk()->assertDontSeeText('Unavailable sample')
        ->assertViewHas('books', fn ($items) => $items->total() === 13 && $items->count() === 1);
});

it('lists the selected author’s books', function () {
    $book = books::factory()->create();
    $this->get('/authors/'.$book->author_id)->assertOk()->assertSeeText($book->title);
});

it('can seed the demo catalog twice without duplicating books', function () {
    $this->seed();
    $count = books::count();
    expect($count)->toBeGreaterThan(0);
    $this->seed();
    expect(books::count())->toBe($count);
});

it('shows only books linked to the selected genre', function () {
    $genre = genres::create(['name' => 'History', 'slug' => 'history']);
    $book = books::factory()->create(['title' => 'Included title']);
    books::factory()->create(['title' => 'Excluded title']);
    $book->genres()->attach($genre->id);
    $this->get('/genres/'.$genre->id)->assertOk()->assertSeeText('Included title')
        ->assertDontSeeText('Excluded title');
});

it('returns 404 for missing records', function () {
    $this->get('/authors/999999')->assertNotFound();
    $this->get('/genres/999999')->assertNotFound();
    $this->get('/books/00000000-0000-4000-8000-000000000000')->assertNotFound();
});
