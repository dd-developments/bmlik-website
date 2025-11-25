<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeCommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/posts/{post:slug}', [PostController::class, 'show'])
    ->name('posts.show');

Route::post('/posts/{post:slug}/comments', [PostController::class, 'storeComment'])
    ->name('posts.comments.store');

Route::post('/posts/{post:slug}/like', [LikeController::class, 'store'])
    ->name('posts.like');


Route::post('/comments/{comment}/like', [LikeCommentController::class, 'store'])
    ->name('comments.like');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/privacy', fn () => view('pages.privacy'))->name('privacy');

Route::prefix('over')->name('over.')->group(function () {
    Route::get('/', fn () => view('pages.over.index'))->name('index');
    Route::get('/visie-missie', fn () => view('pages.over.visie-missie'))->name('visie');
    Route::get('/medewerkers', fn () => view('pages.over.medewerkers'))->name('medewerkers');
    Route::get('/raad-van-bestuur', fn () => view('pages.over.raad'))->name('raad');
    Route::get('/partners', fn () => view('pages.over.partners'))->name('partners');
});


Route::get('/vergaderzaal-zolder', function () {
    $photos = [
        asset('images/zolder/1.jpg'),
        asset('images/zolder/2.jpg'),
        asset('images/zolder/3.jpg'),
    ];
    return view('pages.vergaderzaal-zolder', compact('photos'));
})->name('zaal.zolder');

Route::get('/kantoren-verdieping-1', function () {
    $photos = [
        asset('images/kantoren/v1/1.jpg'),
        asset('images/kantoren/v1/2.jpg'),
        asset('images/kantoren/v1/3.jpg'),
    ];
    $gallery = [
        asset('images/kantoren/v1/g1.jpg'),
        asset('images/kantoren/v1/g2.jpg'),
        asset('images/kantoren/v1/g3.jpg'),
        asset('images/kantoren/v1/g4.jpg'),
        asset('images/kantoren/v1/g5.jpg'),
        asset('images/kantoren/v1/g6.jpg'),
    ];
    return view('pages.kantoor-v1', compact('photos','gallery'));
})->name('huur.kantoor.v1');

Route::get('/kantoren-verdieping-2', function () {
    $photos = [
        asset('images/kantoren/v2/1.jpg'),
        asset('images/kantoren/v2/2.jpg'),
        asset('images/kantoren/v2/3.jpg'),
    ];
    $gallery = [
        asset('images/kantoren/v2/g1.jpg'),
        asset('images/kantoren/v2/g2.jpg'),
        asset('images/kantoren/v2/g3.jpg'),
        asset('images/kantoren/v2/g4.jpg'),
        asset('images/kantoren/v2/g5.jpg'),
        asset('images/kantoren/v2/g6.jpg'),
    ];
    return view('pages.kantoor-v2', compact('photos','gallery'));
})->name('huur.kantoor.v2');



Route::prefix('grote-zaal')->name('zaal.')->group(function () {
    Route::get('/', [ReservationController::class, 'index'])->name('grote');        // pages/zaal/index.blade.php
    Route::get('/boek', [ReservationController::class, 'bookForm'])->name('book.form'); // pages/zaal/book.blade.php (formulier pagina)
    Route::post('/boek', [ReservationController::class, 'book'])->name('book');    // submit
});

Route::get('/api/zaal/events', [ReservationController::class, 'events'])->name('zaal.events');

Route::prefix('werking')->name('werking.')->group(function () {
    Route::get('/', fn() => view('pages.werking.index'))->name('index');
    Route::get('/dossiers', fn() => view('pages.werking.dossiers'))->name('dossiers');
    Route::get('/themawerking', fn() => view('pages.werking.thema'))->name('thema');
    Route::get('/17-10', fn() => view('pages.werking.1710'))->name('1710');
    Route::get('/programma', fn() => view('pages.werking.programma'))->name('programma');
    Route::get('/vormingen', fn() => view('pages.werking.vormingen'))
        ->name('vormingen');

});

Route::view('/vrijwilligerswerk', 'pages.vrijwilligerswerk')->name('vrijwilligerswerk');
Route::view('/nieuwsbrieven', 'pages.nieuwsbrieven')->name('nieuwsbrieven');
Route::view('/steun-ons', 'pages.steun')->name('steun');
Route::get('/projecten', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projecten/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
