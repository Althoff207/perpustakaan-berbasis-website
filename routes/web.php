<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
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

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', function () {
    return view('backend.about.index');
})->name('about');

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login-user', [AuthController::class, 'login']);

Route::resource('/books', BookController::class)/*->middleware('auth')*/;
Route::resource('/authors', AuthorController::class);
Route::resource('/categories', CategoryController::class);
Route::resource('/admins', AdminController::class);
Route::resource('/students', StudentController::class);