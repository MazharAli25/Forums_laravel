<?php

use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\CommentController;
use App\Models\Categories;
use App\Http\Controllers\ThreadController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterationController;



Route::get('/', [CategoriesController::class, 'categories'])->name('index');


// Route::resource('/thread', ThreadController::class);

Route::post('/login', [RegisterationController::class, 'login'])->name('login');

Route::post('/signup', [RegisterationController::class, 'signup'])->name('register');
Route::view('/myprofile', 'myprofile')->name('myprofile');
// Route::get('/cats', [CategoriesController::class, 'homecat'])->name('cats');



Route::middleware(['auth'])->group(function () {
    
    Route::group(['prefix' => '/thread'], function () {
        Route::get('/', [ThreadController::class, 'index'])->name('thread.index');
        Route::get('/threadlist/{id}', [CategoriesController::class, 'threadlist'])->name('threadlist');
        Route::get('/create', [ThreadController::class, 'create'])->name('thread.create');
        Route::post('/store', [ThreadController::class, 'store'])->name('thread.store');
        Route::get('/{thread}/edit', [ThreadController::class, 'edit'])->name('thread.edit');
        Route::delete('/{thread}', [ThreadController::class, 'destroy'])->name('thread.destroy');
        Route::get('/show/{thread}', [ThreadController::class, 'show'])->name('thread.show');
        Route::resource('comment', CommentController::class);
        Route::get('/threads/{thread}/comments', [CommentController::class, 'index'])->name('comments.index');
    });
    Route::put('/thread/{thread}', [ThreadController::class, 'update'])->name('thread.update');
    Route::get('/myprofile', [ThreadController::class, 'myposts'])->name('myprofile');
    Route::get('/edit/{id}', [ThreadController::class, 'edit'])->name('editpost');
    Route::post('/logout', [RegisterationController::class, 'logout'])->name('logout');
    Route::delete('/delete/{thread}', [ThreadController::class, 'destroy'])->name('delete');
});
