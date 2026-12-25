<?php

use App\Models\Job;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;


Route::view('/', 'Home');
Route::view('/about', 'about');
Route::view('/contact', 'contact');
Route::resource('jobs', JobController::class);


// Route::controller(JobController::class)->group( function(){
// Route::get('/jobs', 'index');
// Route::get('/jobs/create','create');
// Route::post('/jobs','store');
// Route::get('/jobs/{job}', 'show');
// Route::get('/jobs/{job}/edit','edit');
// Route::patch('/jobs/{job}','update');
// Route::delete('/jobs/{job}', 'destroy');
// });

