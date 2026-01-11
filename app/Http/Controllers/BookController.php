<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

/**
 * Controller for managing Book resources.
 */
class BookController extends Controller
{
    /**
     * Show the form for creating a new book.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Store a newly created book in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
        ]);

        Book::create($validated);

        return redirect()->route('catalog.index')->with('success', 'Book added successfully!');
    }

    /**
     * Display the specified book with its active loans.
     *
     * @param  \App\Models\Book  $book
     * @return \Illuminate\View\View
     */
    public function show(Book $book)
    {
        $activeLoans = $book->loans()->whereNull('returned_at')->with('member')->get();
        return view('books.show', compact('book', 'activeLoans'));
    }

    /**
     * Show the form for editing the specified book.
     *
     * @param  \App\Models\Book  $book
     * @return \Illuminate\View\View
     */
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    /**
     * Update the specified book in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Book  $book
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
        ]);

        $book->update($validated);

        return redirect()->route('catalog.index')->with('success', 'Book updated successfully!');
    }

    /**
     * Remove the specified book from storage (Soft Delete).
     *
     * @param  \App\Models\Book  $book
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('catalog.index')->with('success', 'Book moved to trash.');
    }

    /**
     * Display a listing of the soft-deleted books.
     *
     * @return \Illuminate\View\View
     */
    public function trash()
    {
        $books = Book::onlyTrashed()->get();
        return view('books.trash', compact('books'));
    }

    /**
     * Restore the specified soft-deleted book.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function restore($id)
    {
        $book = Book::onlyTrashed()->findOrFail($id);
        $book->restore();
        return redirect()->route('books.trash')->with('success', 'Book restored successfully.');
    }

    /**
     * Permanently remove the specified book from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function forceDelete($id)
    {
        $book = Book::onlyTrashed()->findOrFail($id);
        $book->forceDelete();
        return redirect()->route('books.trash')->with('success', 'Book permanently deleted.');
    }
}
