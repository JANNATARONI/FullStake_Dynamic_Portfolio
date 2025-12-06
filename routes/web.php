<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ContactController;

// Home
Route::get('/', [PortfolioController::class, 'index'])->name('home');

// About page
Route::get('/about', [PortfolioController::class, 'about'])->name('about');

// Projects page
Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');

// Contact page (GET)
Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');

// Contact form submit (POST)
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
