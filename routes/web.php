<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\indexcontroller;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ViewController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth.login');
});

Route::get('/index', [indexcontroller::class,'index_page']);

Route::get('/Logout', [AuthenticatedSessionController::class, 'logout']);
                

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
Route::get('/my_account', [AccountController::class,'accountPage']);
Route::get('/showPost', [PostController::class,'postPage']);
Route::get('/showprofile', [ProfileController::class,'profilePage']);
Route::post('/upload_post', [PostController::class,'upload_post']);
Route::post('/upload_profile', [ProfileController::class,'upload_profile']);


Route::get('/view/{id}', [ViewController::class,'views']);
Route::post('/like/{id}', [LikeController::class,'likes']);
