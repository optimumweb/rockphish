<?php

use App\Http\Controllers\PhishController;
use App\Http\Controllers\ProfileController;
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

Route::get('/', function () {
    return view('home');
})->name('home');

/*
|--------------------------------------------------------------------------
| Admin (authenticated)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Phishing tracking (public)
|--------------------------------------------------------------------------
| Served on campaign domains, with a fallback on the app's own domain.
*/

Route::domain('{domain}')->name('phish.')->group(function () {
    Route::get('/open/{email}', [PhishController::class, 'opened'])->name('opened');
    Route::get('/hook/{email}', [PhishController::class, 'hooked'])->name('hooked');
    Route::post('/hook/{email}', [PhishController::class, 'submitted'])->name('submitted');
});

// Fallback routes (served from the app's own domain) used to generate tracking
// URLs for campaigns that have no domain set. Named so route() can target them.
Route::name('phish.default.')->group(function () {
    Route::get('/open/{email}', [PhishController::class, 'opened'])->name('opened');
    Route::get('/hook/{email}', [PhishController::class, 'hooked'])->name('hooked');
    Route::post('/hook/{email}', [PhishController::class, 'submitted'])->name('submitted');
});
