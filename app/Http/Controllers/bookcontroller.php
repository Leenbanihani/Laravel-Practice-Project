<?php

namespace App\Http\Controllers;
use App\Models\books;
use App\Models\authors;



 class bookcontroller extends Controller
{
function index()
{
    $query = books::with(['authors', 'genres']);

    if (request('available')) {
        $query->where('is_available', true);
    }

    $books = $query->latest()->paginate(12);

    return view('books', compact('books'));
}
function show( string $id)
{
    $book = books::with(['authors', 'genres', 'reviews' => function ($query) {
    $query->latest();
}])
        ->findOrFail($id);

    $otherBooks = books::where('author_id', $book->author_id)
        ->where('id', '!=', $book->id)
        ->take(4)
        ->get();

    return view('books.show', compact('book', 'otherBooks'));
}

function author(string $id)
{
    $author = authors::with('books')->findOrFail($id) ;
    $books=$author->books()->paginate(9);

    return view('authors.show', compact('author', 'books'));
}


}