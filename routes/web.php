<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BmiController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ContactCotroller;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\Auth\LoginController;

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

Route::get('/home', function () {
    return view('welcome');
});

Route::get('home', [HomeController::class, 'index'])->name('home');
Route::get('programs', [ProgramController::class, 'index'])->name('programs');
Route::get('plans', [PlanController::class, 'index'])->name('plans');
Route::get('trainers', [TrainerController::class, 'index'])->name('trainers');
Route::get('bmi', [BmiController::class, 'index'])->name('bmi');
Route::get('blogs', [BlogController::class, 'index'])->name('blogs');
Route::get('contact', [ContactCotroller::class, 'index'])->name('contact');
Route::post('contact', [ContactCotroller::class, 'store'])->name('store');

Auth::routes();
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// Route::get('/home', [HomeController::class, 'index'])->name('home');
