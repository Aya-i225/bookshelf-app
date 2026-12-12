<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RankingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [BookController::class, 'index'])->name('books.index');

//仮ルート
Route::get('/ranking', [RankingController::class, 'index'])
    ->name('ranking.index');

Route::middleware('auth')->group(function () {
    Route::get('/books/create', fn () => abort(501))->name('books.create');
    Route::get('/favorites', [FavoriteController::class, 'index'])
    ->name('favorites.index');
    Route::get('/genres', fn () => abort(501))->name('genres.index');
    Route::post('/books/{book}/favorites', [FavoriteController::class, 'toggle'])
    ->name('favorites.toggle');
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])
    ->name('reviews.store');
    Route::post('/reviews/{review}/like', [ReviewController::class, 'toggleLike'])
    ->name('reviews.like');
});

Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
