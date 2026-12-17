<?php
use Illuminate\Support\Arr;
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

Route::get('/jobs', function(){
    return view('jobs',
    ['jobs' => [
        [
            'id' => 1,
            'title' => 'director',
            'salary' => '50,000',
            'company' => 'F.S stedios'
        ],
        [
            'id' => 2,
            'title' => 'programmer',
            'salary' => '60,000',
            'company' => 'K.D software'
        ],
        [
            'id' => 3,
            'title' => 'designer',
            'salary' => '45,000',
            'company' => 'K.S design'
        ]
    ]
     ]);
});

Route::get('/jobs/{id}', function($id){
        $jobs = [

        [
            'id' => 1,
            'title' => 'director',
            'salary' => '50,000',
            'company' => 'F.S stedios'
        ],
        [
            'id' => 2,
            'title' => 'programmer',
            'salary' => '60,000',
            'company' => 'K.D software'
        ],
        [
            'id' => 3,
            'title' => 'designer',
            'salary' => '45,000',
            'company' => 'K.S design'
        ]
    ];

    $job = Arr::first($jobs, fn($job) => $job['id'] == $id);
    return view('job', ['job'=> $job]);
});
