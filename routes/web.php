<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Route for the landing page
Route::get('/', function () {
    return Inertia::render('Landing');
})->name('landing');

// Route for the services page
Route::get('/products', function () {
    return Inertia::render('Products');
})->name('products');

// Route for the about me page
Route::get('/about', function () {
    return Inertia::render('About');
})->name('about');

// Route for the contact page
Route::get('/contact', function () {
    return Inertia::render('Contact');
})->name('contact');

require __DIR__.'/auth.php';
