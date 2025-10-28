<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class LibraryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $books = $user->libraryBooks()->get();
        return response()->json($books);
    }

    public function addBook(Request $request, $bookId)
    {
        $user = $request->user();
        $book = Book::find($bookId);

        if (!$book) {
            return response()->json(['message' => 'Buku tidak ditemukan'], 404);
        }

        $category = $request->input('category', 'Terbaru');

        $user->libraryBooks()->syncWithoutDetaching([
            $bookId => ['category' => $category]
        ]);

        return response()->json(['message' => 'Buku berhasil ditambahkan ke library']);
    }


    public function removeBook(Request $request, $bookId)
    {
        $user = $request->user();

        $user->libraryBooks()->detach($bookId);

        return response()->json(['message' => 'Buku dihapus dari library']);
    }
}
