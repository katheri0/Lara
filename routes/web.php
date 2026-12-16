<?php

use Illuminate\Support\Facades\Route;

// Route::inertia('/', 'welcome')->name('Home');

Route::get('/', function(){
    return view('Home');
});

Route::get('/about', function(){
    return view('about');
});

Route::get('/contact', function(){
    return view('contact');
});
