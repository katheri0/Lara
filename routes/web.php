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
    $jobs = Job::with('employer','tags')->get() ;

    return view('jobs',[ 'jobs' => $jobs]);
});

Route::get('/jobs/{id}', function($id) {

    $job = Job::find($id);
    return view('job', ['job'=> $job]);
});
