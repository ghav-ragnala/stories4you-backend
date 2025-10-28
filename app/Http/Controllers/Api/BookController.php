<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->only(['readNow']);
    }

    public function index(Request $request)
    {
        $type = $request->query('type');
        $genre = $request->query('genre'); 
        $status = $request->query('status');
        $sort = $request->query('sort');

        $query = Book::query();

        // ====== FILTERS ======
        if ($type) {
            $query->where('type', $type);
        }

        if ($genre) {
            $query->where('genre', $genre);
        }

        if ($status) {
            $query->where('status', $status);
        }

        // ====== SORTING ======
        if ($sort === 'rating') {
            $query->orderByDesc('rating');
        } elseif ($sort === 'readers') {
            $query->orderByDesc('readers');
        }

        $books = $query->get();

        // ====== GROUP BY GENRE ======
        $grouped = $books->groupBy(function ($book) {
            return $book->genre ?? 'umum';
        })->map(function ($items, $genre) {
            return [
                'name' => ucfirst($genre),
                'books' => $items->values(),
            ];
        })->values();

        return response()->json($grouped);
    }

    public function show($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => 'Buku tidak ditemukan'], 404);
        }

        return response()->json($book);
    }

    public function readNow(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => 'Buku tidak ditemukan'], 404);
        }

        return response()->json([
            'id' => $book->id,
            'title' => $book->title,
            'author' => $book->author,
            'synopsis' => $book->synopsis,
            'image_url' => $book->image_url,
            'type' => $book->type,
            'genre' => $book->genre,
            'rating' => $book->rating,
            'readers' => $book->readers,
            'status' => $book->status,
            'chapters' => $book->chapters,
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        if (!$query) {
            return response()->json([
                'message' => 'Query search kosong',
                'data' => []
            ]);
        }

        $books = Book::where('title', 'like', "%{$query}%")->get();

        return response()->json([
            'message' => 'Hasil pencarian',
            'data' => $books
        ]);
    }
}
