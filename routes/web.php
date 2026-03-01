<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\PostController as AdminPostController;


Route::get('/', [PostController::class, 'home'])->name('home');

Route::view('/about', 'front.pages.about.index')->name('about');
Route::view('/contact', 'front.pages.contact.index')->name('contact');

// არასოდეს გამოიყნო resouce მეთოდი, რადგან ის ავტომატურად ქმნის ყველა რაუტს და შენ არ გჭირდება ყველა მეთოდი
// ასევე  კოდში ნავიგაციისთვის გიშლის ხელს
// დიდ პროექტში მოსაძებნად რთული ხდება
Route::resource('posts', PostController::class);


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// dashbord და admin მემგონი ერთიდა იგივე ლოგიკას ემსახურება. 

Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');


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
//Route::prefix('admin')->name('admin.')->middleware('auth') ეს ნებრ ადგილას გიწერია და იმოერებ კოდს.
// ერთ ჯგუფში მოაქციე
// ადმინის რაუტები გასატანია ცალკე ფაილშია routes/admin.php და იქ წაიღე, შემდეგ აქ require __DIR__.'/admin.php'; დააყენე და ამით კოდი ბევრად უფრო გასაგები და ორგანიზებული იქნება.
require __DIR__.'/auth.php';
