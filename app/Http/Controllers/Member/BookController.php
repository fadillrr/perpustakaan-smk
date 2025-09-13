<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    // app/Http/Controllers/Member/BookController.php
    public function index()
    {
        // Ambil query pencarian dari URL
        $searchQuery = request('search');

        // Query buku, filter berdasarkan pencarian jika ada
        $books = Book::query()
            ->when($searchQuery, function ($query, $search) {
                // Cari di judul atau pengarang
                return $query->where('title', 'like', "%{$search}%")
                            ->orWhere('author', 'like', "%{$search}%");
            })
            // Tampilkan buku yang stoknya lebih dari 0
            ->where('stock', '>', 0)
            // Urutkan berdasarkan judul
            ->orderBy('title', 'asc')
            // Tampilkan 12 buku per halaman
            ->paginate(12);

        return view('member.books.index', [
            'books' => $books,
        ]);
    }
}
