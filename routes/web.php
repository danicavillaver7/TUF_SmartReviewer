<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/upload', function () {
    return view('upload');
});

Route::get('/reviewer', function () {
    return view('reviewer');
});

Route::get('/quiz', function () {
    return view('quiz');
});

Route::get('/results', function () {
    return view('results');
});
Route::get('/register', function () {
    return view('register');
});


Route::get('/', fn() => view('login'));
Route::get('/dashboard', fn() => view('dashboard'));
Route::get('/upload', fn() => view('upload'));
Route::get('/reviewer', fn() => view('reviewer'));
Route::get('/quiz', fn() => view('quiz'));
Route::get('/results', fn() => view('results'));