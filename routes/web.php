<?php
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use App\Models\Job;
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

Route::get('/jobs', function() {
    return view('jobs', ['jobs' => Job::all()]);
});

Route::get('/jobs/{id}', function($id) {

    $job = Job::find($id);
    return view('job', ['job'=> $job]);
});
