<?php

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

use App\Http\Controllers\HomeController;
use App\Http\Controllers\FormController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/boutique', [HomeController::class, 'boutique'])->name('boutique');
Route::get('/membres', [HomeController::class, 'membres'])->name('membres');
Route::get('/expertises', [HomeController::class, 'expertises'])->name('expertises');
Route::get('/atelier', [HomeController::class, 'atelier'])->name('atelier');
Route::get('/labo', [HomeController::class, 'labo'])->name('labo');
Route::get('/apropos', [HomeController::class, 'apropos'])->name('apropos');

Route::post('/contact/submit', [App\Http\Controllers\FormController::class, 'submitContact'])->name('contact.submit');
Route::post('/idea/submit', [App\Http\Controllers\FormController::class, 'submitIdea'])->name('idea.submit');
