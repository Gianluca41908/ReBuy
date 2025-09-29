<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AnnounceController;
use App\Http\Controllers\RevisorController;

// PUBLIC
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/search/announce', [PublicController::class, 'searchAnnounces'])->name('announce.search');
Route::post('/lingua/{lang}', [PublicController::class, 'setLanguage'])->name('setLocale');
// ANNOUNCE
Route::get('/announce', [AnnounceController::class, 'index'])->name('announce.index');
Route::get('/announce/category/{category}', [AnnounceController::class, 'indexCategory'])->name('announce.index-category');
Route::get('/announce/show/{announce}', [AnnounceController::class, 'show'])->name('announce.show');
// REVISOR
Route::patch('/accept/{announce}', [RevisorController::class, 'accept'])->name('accept');
Route::patch('/reject/{announce}', [RevisorController::class, 'reject'])->name('reject');
Route::get('/make/revisor/{user}', [RevisorController::class, 'makeRevisor'])->name('make.revisor');

Route::middleware(['auth'])->group(function (){
    // ANNOUNCE
    Route::get('/announce/create', [AnnounceController::class, 'create'])->name('announce.create');
    // REVISOR
    Route::get('/revisor/request', [RevisorController::class, 'becomeRevisor'])->name('become.revisor');
});

Route::middleware('isRevisor')->group(function (){
    // REVISOR
    Route::get('/revisor/index', [RevisorController::class, 'index'])->name('revisor.index');
});

Route::middleware('auth')->group(function (){
    // ANNOUNCE
    Route::get('/announce/my-index', [AnnounceController::class, 'myIndex'])->name('announce.my-index');
    Route::delete('/announce/destroy/{announce}', [AnnounceController::class, 'destroy'])->name('announce.destroy');
});

