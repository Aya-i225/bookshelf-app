<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request, Book $book)
    {
        $request->user()->favoriteBooks()->toggle($book->id);

        return back();
    }
}
