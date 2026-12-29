<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookRead;

class ReadActivityController extends Controller
{
    public function index()
    {
        $topBooks = Book::with('category')->withCount('reads')->orderByDesc('reads_count')->get();
        $latestReads = BookRead::with(['book', 'user'])->latest()->take(20)->get();
        $totalReads = BookRead::count();

        return view('admin.activity.index', compact('topBooks', 'latestReads', 'totalReads'));
    }
}