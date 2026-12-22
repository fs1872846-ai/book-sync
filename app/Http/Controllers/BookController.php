<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Menampilkan daftar buku
    public function index()
    {
        $books = Book::latest()->paginate(10);

        return view('books.index', compact('books'));
    }

    // Menampilkan formulir tambah buku
    public function create()
    {
        return view('books.create');
    }

    // Menyimpan buku baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'external_id' => 'required|string|max:255|unique:books,external_id',
            'title' => 'required|string|max:255',
            'author_name' => 'nullable|string',
            'first_publish_year' => 'nullable|integer|min:1|max:9999',
        ]);

        $validated['author_name'] = !empty($validated['author_name'])
            ? array_map('trim', explode(',', $validated['author_name']))
            : [];

        // Menandai waktu perubahan data lokal
        $validated['synced_at'] = now();

        Book::create($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    // Menampilkan formulir edit buku
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // Memperbarui data buku
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'external_id' => 'required|string|max:255|unique:books,external_id,' . $book->id,
            'title' => 'required|string|max:255',
            'author_name' => 'nullable|string',
            'first_publish_year' => 'nullable|integer|min:1|max:9999',
        ]);

        $validated['author_name'] = !empty($validated['author_name'])
            ? array_map('trim', explode(',', $validated['author_name']))
            : [];

        // Memperbarui waktu perubahan data lokal
        $validated['synced_at'] = now();

        $book->update($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    // Menghapus buku
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}
