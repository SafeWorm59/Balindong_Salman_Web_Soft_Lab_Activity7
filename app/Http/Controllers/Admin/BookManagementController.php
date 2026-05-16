<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Pagination\Paginator;
use Illuminate\View\View;

class BookManagementController extends Controller
{
    /**
     * Display a paginated list of books.
     */
    public function index(): View
    {
        $books = Book::with('category')
            ->latest()
            ->paginate(20);

        return view('admin.books.index', compact('books'));
    }

    /**
     * Show the form for creating a new book.
     */
    public function create(): View
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    /**
     * Show the form for editing a book.
     */
    public function edit(Book $book): View
    {
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }
}
