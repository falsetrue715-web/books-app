<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Genre;

class BookController extends Controller
{
    public function index()
    {
        // genre relation
        $books = Book::with('genre')->paginate(10);
        return view('books.index', compact('books'));
    }

    public function create()
    {
        // dropdown
        $genres = Genre::all();
        return view('books.create', compact('genres'));
    }

    public function store(Request $request)
    {
        // input validation
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'published_year' => 'required|digits:4|integer',
            'genre_id'       => 'required|exists:genres,id',
            'synopsis'       => 'nullable|string',
            'cover_image'    => 'nullable|image|max:2048',
        ]);

        // upload image
        if($request->hasFile('cover_image')){
            $path = $request->file('cover_image')->store('covers','public');
            $data['cover_image'] = $path;
        }

        Book::create($data);
        return redirect()->route('books.index')
                         ->with('success','Book created successfully.');
    }

    public function edit(Book $book)
    {
        $genres = Genre::all();
        return view('books.edit', compact('book','genres'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'published_year' => 'required|digits:4|integer',
            'genre_id'       => 'required|exists:genres,id',
            'synopsis'       => 'nullable|string',
            'cover_image'    => 'nullable|image|max:2048',
        ]);

        if($request->hasFile('cover_image')){
            $path = $request->file('cover_image')->store('covers','public');
            $data['cover_image'] = $path;
        }

        $book->update($data);
        return redirect()->route('books.index')
                         ->with('success','Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')
                         ->with('success','Book deleted successfully.');
    }
}
