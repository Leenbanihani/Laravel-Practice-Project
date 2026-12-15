<?php

namespace App\Http\Controllers;

use App\Models\genres;
use Illuminate\View\View;

class genrecontroller extends Controller
{
    public function index(): View
    {
        $genres = genres::all();

        return view('genres', compact('genres'));
    }

    public function show(string $id): View
    {
        $genre = genres::findOrFail($id);
        $books = $genre->books()->orderBy('books.id')->paginate(12);

        return view('genres.show', compact('genre', 'books'));
    }
}
