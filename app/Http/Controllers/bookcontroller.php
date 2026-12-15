<?php

namespace App\Http\Controllers;
use App\Models\books;
use Illuminate\View\View;

class bookcontroller extends Controller
{
    public function index(): View
    {
        $query = books::with(['authors', 'genres']);

        if (request()->boolean('available')) {
            $query->where('is_available', true);
        }

        $books = $query->latest()->orderBy('id')->paginate(12);

        return view('books', compact('books'));
    }

    public function show(string $id): View
    {
        $book = books::with([
            'authors',
            'genres',
            'reviews' => fn ($query) => $query->latest(),
        ])->findOrFail($id);

        return view('books.show', compact('book'));
    }
}
