<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\BorrowingController;
use App\Http\Controllers\Api\AuthorController;
use App\Http\Controllers\Api\PublisherController;
use App\Http\Controllers\Api\MemberController;

Route::apiResource('books', BookController::class);

Route::apiResource('categories', CategoryController::class);

Route::apiResource('authors', AuthorController::class);

Route::apiResource('publishers', PublisherController::class);

Route::apiResource('members', MemberController::class);

Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{id}', [UserController::class, 'show']);

Route::get('/borrowings', [BorrowingController::class, 'index']);
Route::post('/borrowings', [BorrowingController::class, 'store']);
Route::get('/borrowings/{id}', [BorrowingController::class, 'show']);
Route::put('/borrowings/{id}/pengembalian', [BorrowingController::class, 'pengembalian']);
