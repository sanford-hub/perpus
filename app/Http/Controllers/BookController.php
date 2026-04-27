<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    protected function ensureAdmin(): void
    {
        if (! auth()->user()->isAdmin()) {
            abort(403);
        }
    }

    public function index()
    {
        $books = Book::orderBy('title')->get();

        return view('library.index', [
            'books' => $books,
        ]);
    }

    public function create()
    {
        $this->ensureAdmin();

        return view('library.form', [
            'book' => new Book(),
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $attributes = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'author' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('book-covers', $file, $filename);
            $attributes['cover_image'] = $filename;
        }

        Book::create($attributes);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        $this->ensureAdmin();

        return view('library.form', [
            'book' => $book,
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $this->ensureAdmin();

        $attributes = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'author' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'cover_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        if ($request->hasFile('cover_image')) {
            // Delete old cover if exists
            if ($book->cover_image) {
                Storage::disk('public')->delete('book-covers/' . $book->cover_image);
            }
            
            $file = $request->file('cover_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('book-covers', $file, $filename);
            $attributes['cover_image'] = $filename;
        }

        $book->update($attributes);

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $this->ensureAdmin();

        // Delete cover image if exists
        if ($book->cover_image) {
            Storage::disk('public')->delete('book-covers/' . $book->cover_image);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }
}
