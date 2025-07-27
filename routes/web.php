<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Posts;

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
Route::get('', fn() => view('pages.home'))->name('home');

Route::prefix('')->name('posts.')->group(function () {
    Route::get('/index', Posts\IndexController::class)->name('index');
    Route::get('/create', fn() => view('pages.posts.create'))->name('create');
    Route::post('/store', Posts\StoreController::class)->name('store');
    Route::get('/{post:hash}', Posts\ShowController::class)->name('show');
    Route::get('/{post:hash}/edit', Posts\EditController::class)->name('edit');
    Route::put('/{post:hash}', Posts\UpdateController::class)->name('update');
    Route::delete('/{post:hash}', Posts\DeleteController::class)->name('destroy');
    Route::get('/{post:hash}/password', fn(\App\Models\Post $post) => view('pages.posts.password', compact('post')))->name('password');
    Route::post('/{post:hash}/password', Posts\PasswordVerifyController::class)->name('password.verify');
});
