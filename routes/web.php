<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowingController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [BorrowingController::class, 'dashboard'])->name('dashboard');

Route::resource('categories', CategoryController::class);
Route::resource('books', BookController::class);
Route::resource('members', MemberController::class);
Route::resource('borrowings', BorrowingController::class);

Route::put('borrowings/{borrowing}/return', [BorrowingController::class, 'return'])
    ->name('borrowings.return');
