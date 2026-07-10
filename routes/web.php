<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\postController; // Siguri bli p sghira kima 3ndek f smit l-fichier

// 1. Redirection mn la page d'accueil direct l /feed
Route::get('/', function () {
    return redirect()->route('feed');
});

// 2. La route li kanti nsaytiha wla mat-save-atch:
Route::get('/feed', [postController::class, 'index'])->name('feed');

// La route li gha t-stqbel la data dyal l-post jdid:
Route::post('/posts', [postController::class, 'store'])->name('posts.store');