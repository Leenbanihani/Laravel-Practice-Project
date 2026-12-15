<?php

namespace App\Http\Controllers;

use App\Models\authors;
use Illuminate\View\View;

class authorcontroller extends Controller
{
    public function index(): View
    {
        $authors = authors::withCount('books')->get();

        return view('authors', compact('authors'));
    }

    public function show(string $id): View
    {
        $author = authors::findOrFail($id);
        $books = $author->books()->orderBy('id')->paginate(9);

        return view('authors.show', compact('author', 'books'));
    }
}
