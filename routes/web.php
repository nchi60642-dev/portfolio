
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('home');
})->name('about');

Route::get('/projects', function () {
    return view('home');
})->name('projects');

Route::get('/contact', function () {
    return view('home');
})->name('contact');

Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('contact.send');
