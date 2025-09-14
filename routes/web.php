<?php

use App\Http\Controllers\Artical\ArticalControl;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ExperimentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\test;
use Illuminate\Support\Facades\Route;
// Route::get('/', function () {
//     return view('welcome');
// });
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/comment', [CommentController::class, 'add'])->name('comment');

});
// Route::get(
//     '/',
//     [
//         ExperimentController::class,
//         'view'
//     ]
// )->name('dashboard');
Route::get('/', [
    ExperimentController::class,
    'view'
]
)->name('index');

Route::get('/aboutUs', function () {
    return view('aboutUs');
})->name("aboutUs");

Route::get('/artical', function () {
    return view('artical');
});
Route::get('/bookAppointment', function () {
    return view('bookAppointment');
})->name('bookAppointment');


Route::get('/experiment', [ExperimentController::class, 'mainViews'])->name('experiment');


// Route::get('/test', function () {
//     return view('test');
// });
Route::get('artical/{id}', [ArticalControl::class, 'view'])->name('artical.view');

Route::middleware('auth')->group(function () {

});

require __DIR__ . '/auth.php';
