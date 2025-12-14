

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Welcome page
Route::get('/', function () {
    return view('welcome');
});

// Auth scaffolding routes
Auth::routes();

/*
|--------------------------------------------------------------------------
| Home & Profile
|--------------------------------------------------------------------------
*/

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Posts Routes
|--------------------------------------------------------------------------
*/
// Create
Route::get('/post/create', [PostController::class, 'create'])->name('post.create');


// List all posts
Route::get('/posts', [PostController::class, 'index'])->name('posts');

// Trashed posts
Route::get('/posts/trashed', [PostController::class, 'postsTrashed'])->name('posts.trashed');


// Store (must be POST)
Route::post('/post/store', [PostController::class, 'store'])->name('post.store');

// Show post
Route::get('/post/show/{slug}', [PostController::class, 'show'])->name('post.show');

// Edit
Route::get('/post/{id}', [PostController::class, 'edit'])->name('post.edit');

// Update (must be PUT)
Route::put('/post/update/{id}', [PostController::class, 'update'])->name('post.update');

// Soft delete (must be DELETE)
Route::delete('/post/destroy/{id}', [PostController::class, 'destroy'])->name('post.destroy');

// Hard delete
Route::delete('/post/hdelete/{id}', [PostController::class, 'hdelete'])->name('post.hdelete');

// Restore
Route::get('/post/restore/{id}', [PostController::class, 'restore'])->name('post.restore');


// Tags Routes

// List all posts
Route::get('/tags', [TagController::class, 'index'])->name('tags.index');


// Create
Route::get('/tags/create', [TagController::class, 'create'])->name('tags.create');
// Store (must be POST)
Route::post('/tags/store', [TagController::class, 'store'])->name('tags.store');

// Edit
Route::get('/tags/{id}', [TagController::class, 'edit'])->name('tags.edit');

// Update (must be PUT)
Route::put('/tags/update/{id}', [TagController::class, 'update'])->name('tags.update');

// destroy (must be DELETE)
Route::delete('/tags/destroy/{id}', [TagController::class, 'destroy'])->name('tags.destroy');




// Users Routes
Route::get('/users', [UserController::class, 'index'])->name('users.index');


// Create
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
// Store (must be POST)
Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
// destroy (must be DELETE)
Route::delete('/users/destroy/{id}', [UserController::class, 'destroy'])->name('users.destroy');
