<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

/**
 * Controller for handling the public facing catalog view.
 */
class CatalogController extends Controller
{
    /**
     * Display the book catalog.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $books = Book::all();
        return view('catalog.index', compact('books'));
    }
}
