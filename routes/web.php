<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\PostCategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', function () {
    return view('welcome');
})->name('inicio');

Route::get('jobs/{job}', [JobController::class, 'show'])->name('job.show');
Route::get('blog/{post}', [PostController::class, 'show'])->name('posts.show');
Route::get('tags/{tag}', [TagController::class, 'show'])->name('tags.show');
Route::get('post-categories/{postCategory}', [PostCategoryController::class, 'show'])->name('post-categories.show');
Route::get('blog', [PostController::class, 'index'])->name('posts.index');
Route::get('resources-es', [ResourceController::class, 'index'])->name('resources.index');
Route::get('resources/{resource}', [ResourceController::class, 'show'])->name('resources.show');
Route::post('contact', [ContactController::class, 'store'])->name('contact.create');
Route::post('newsletter', [ContactController::class, 'newsLetter'])->name('newsletter');
Route::post('review/{post}', [ReviewController::class, 'store'])->name('reviews.store');
