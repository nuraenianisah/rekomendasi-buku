<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookRead;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $categoryId = $request->query('kategori');

        $books = Book::with('category')
            ->withCount('reads')
            ->when($categoryId, fn($query) => $query->where('category_id', $categoryId))
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('title', 'like', "%{$q}%")
                        ->orWhere('topics', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'q', 'categories', 'categoryId'));
    }

    public function show($id)
    {
        $book = Book::with('category')->withCount('reads')->findOrFail($id);

        return view('books.show', compact('book'));
    }

    public function read($id)
    {
        $book = Book::findOrFail($id);

        if (!$book->link) {
            return redirect('/buku/' . $book->id)->with('info', 'Link buku belum tersedia.');
        }

        BookRead::create([
            'book_id' => $book->id,
            'user_id' => auth()->id(),
        ]);

        return redirect()->away($book->link);
    }
}