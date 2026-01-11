<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;

Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
Route::resource('loans', LoanController::class)->only(['index', 'create', 'store', 'update']);
Route::get('books/trash', [BookController::class, 'trash'])->name('books.trash');
Route::patch('books/{id}/restore', [BookController::class, 'restore'])->name('books.restore');
Route::delete('books/{id}/force-delete', [BookController::class, 'forceDelete'])->name('books.forceDelete');
Route::resource('books', BookController::class);

Route::get('members/trash', [MemberController::class, 'trash'])->name('members.trash');
Route::patch('members/{id}/restore', [MemberController::class, 'restore'])->name('members.restore');
Route::delete('members/{id}/force-delete', [MemberController::class, 'forceDelete'])->name('members.forceDelete');
Route::resource('members', MemberController::class);