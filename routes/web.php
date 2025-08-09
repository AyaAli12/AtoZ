<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\room\RoomController;
use App\Http\Controllers\topic\TopicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/




Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::get('/', [HomeController::class,'redirect']);

    Route::get('/index',[RoomController::class,'index'])->name('index');
Route::get('/create',[RoomController::class,'create'])->name('rooms.create');
Route::get('/remove/{id}',[RoomController::class,'remove'])->name('rooms.remove');
Route::get('/edit/{id}',[RoomController::class,'edit'])->name('rooms.edit');
Route::put('/update/{id}',[RoomController::class,'update'])->name('rooms.update');
Route::get('/show/{id}',[RoomController::class,'show'])->name('rooms.show');
Route::post('/store',[RoomController::class,'store'])->name('rooms.store');
Route::post('/destroy/{id}',[RoomController::class,'destroy'])->name('rooms.destroy');
Route::get('/topics',[TopicController::class,'index'])->name('topics.index');



});

require __DIR__.'/auth.php';
