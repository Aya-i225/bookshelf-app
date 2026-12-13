<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use App\Http\Requests\StoreBookRequest;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('genres')
            ->withAvg('reviews', 'rating')
            ->latest('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('books.index', compact('books'));
    }

    public function show(Book $book)
    {
        $book->load(['genres', 'reviews.user', 'reviews.likedByUsers']);

        return view('books.show', compact('book'));
    }

    public function create()
    {
        $genres = Genre::orderBy('id')->get();

        return view('books.create', compact('genres'));
    }

    public function store(StoreBookRequest $request)
    {
        $validated = $request->validated();

        $genreIds = $validated['genres'];
    unset($validated['genres']);

        $validated['user_id'] = $request->user()->id;

        DB::transaction(function () use ($validated, $genreIds) {
            $book = Book::create($validated);
            $book->genres()->sync($genreIds);
        });

        return redirect()->route('books.index')
            ->with('success', '書籍を登録しました。');
    }
}
