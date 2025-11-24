<?php

use Illuminate\Support\Facades\Route;

// Login & Regist Views
Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});


// Profile
Route::get('/profile', function () {
    return view('logged-in/profile/self-profile');
});

Route::get('/data-profile', function () {
    return view('logged-in/profile/data-profile');
});



// Logged-out Views
Route::get('/', function () {
    return view('logged-out/landing-page');
});

Route::get('/logged-out-about', function () {
    return view('logged-out/lo-about');
});

Route::get('/logged-out-contact', function () {
    return view('logged-out/lo-contact');
});



// Logged-in Views
Route::get('/home', function () {
    return view('logged-in/home');
});

Route::get('/about', function () {
    return view('logged-in/about');
});

Route::get('/contact', function () {
    return view('logged-in/contact');
});

Route::get('/services', function () {
    return view('logged-in/services');
});




// Services Views
Route::get('/meal-planner', function () {
    return view('service/meal-planner');
});

Route::get('/meal-detector', function () {
    return view('service/meal-detector');
});

Route::get('/meal-tracker', function () {
    return view('service/meal-tracker');
});