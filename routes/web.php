<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistController;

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

Route::get('/register', [RegistController::class, 'index'])->name('register.index');
Route::post('/register', [RegistController::class, 'store'])->name('register.store');
Route::get('/', function () {
    return view('welcome');
});
