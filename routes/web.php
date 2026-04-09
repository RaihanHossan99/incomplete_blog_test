<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

Route::get('/das', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Admin route
Route::get("/admin/dashboard", [AdminController::class, 'index'])->name("admin.home.page")->middleware(['auth', 'admin']);

// Admin post route
Route::prefix('posts')->group(function(){
    Route::get("/home/page", [AdminController::class, 'postPage'])->name("post.home.page");
    // create post
    Route::get("/create/page", [AdminController::class, 'createPost'])->name("post.page");
    Route::post("/create", [AdminController::class, 'postSubmit'])->name("post.create");
    // edit post
    Route::get("/edit-{id}", [AdminController::class, "editPage"])->name("post.edit.page");
    // update post
    Route::put("/update-{id}", [AdminController::class, "updatePost"])->name("post.update");
    // delete post
    Route::delete("/delete-{id}", [AdminController::class, "deletePost"])->name("post.delete");

    Route::get("/active/user", [AdminController::class, "showFile"])->name("active.user");
})->middleware(['auth', 'admin']);


// User route
Route::get("/", [UserController::class, "index"])->name("home.page");
