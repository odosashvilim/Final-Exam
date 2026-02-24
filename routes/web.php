<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\PostController as AdminPostController;


Route::get('/', [PostController::class, 'home'])->name('home');

Route::view('/about', 'front.pages.about.index')->name('about');
Route::view('/contact', 'front.pages.contact.index')->name('contact');

Route::resource('posts', PostController::class);

Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('posts', \App\Http\Controllers\PostController::class);
});


Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class)->except(['show']);
    Route::resource('posts', AdminPostController::class)->except(['show']);
});

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('services', ServiceController::class)->except(['show']);
});
require __DIR__.'/auth.php';
