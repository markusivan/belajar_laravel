<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EncryptController;
use App\Http\Controllers\FileController;


Route::get('/', function () {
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


Route::get('/encrypt', function () {
    return view('encrypt');
});

Route::post('/encrypt', [EncryptController::class, 'encrypt']);

Route::get('/decrypt', function () {
    return view('decrypt');
});

Route::post('/decrypt', [EncryptController::class, 'decrypt']);


Route::get('/upload', [FileController::class, 'showUploadForm'])->name('file.upload');
Route::post('/upload', [FileController::class, 'uploadFile']);
Route::delete('/file/{id}', [FileController::class, 'delete'])->name('file.delete');


