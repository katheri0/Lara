<?php

use App\Models\Job;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use App\Mail\Jobposted;
use Illuminate\Support\Facades\Mail;

// header
Route::view('/', 'Home');
Route::view('/about', 'about');
Route::view('/contact', 'contact');

Route::get('test', function()
{
    Mail::to('katheri1saleh@gamil.com')->send(
    new Jobposted()
    );
    return 'done';
});

// Job Routes
Route::controller(JobController::class)->group( function(){
Route::get('/jobs', 'index');
Route::get('/jobs/create','create');
Route::post('/jobs','store');
Route::get('/jobs/{job}', 'show');
Route::get('/jobs/{job}/edit','edit')->middleware('auth')->can('edit','job');
// Route::get('/jobs/{job}/edit','edit')->middleware('auth')->can('edit-job','job');
Route::patch('/jobs/{job}','update');
Route::delete('/jobs/{job}', 'destroy');
});

// registering Routes
Route::get('/register', [RegisteredUserController::class, 'create']);
Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1');

// loging Routes
Route::get('/login', [SessionController::class, 'create']);
Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:5,1')->name('login');
Route::post('/logout', [SessionController::class, 'destroy'])->middleware('auth');

// Route::resource('jobs', JobController::class);
