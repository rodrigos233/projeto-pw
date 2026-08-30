<?php

use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpregoController;
use App\Http\Controllers\Auth\LogoutController;

// Rota para a página inicial
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Routes for Emprego
Route::resource('empregos', EmpregoController::class);


Route::post('/empregos/{id}/apply', [EmpregoController::class, 'apply'])->name('empregos.apply');

// Register routes
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Logout route
Route::post('logout', [LogoutController::class, 'destroy'])->name('logout');


// Routes for creating a job, accessible only by recruiters
Route::get('/empregos/criar', [EmpregoController::class, 'create'])->middleware('recruiter');

// Authenticated routes
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');
    });
