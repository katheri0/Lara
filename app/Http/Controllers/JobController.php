<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use Illuminate\Http\Request;
use App\Models\Job;
use Illuminate\Support\Facades\Mail;
use App\Mail\Jobposted;
class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::with('employer', 'tags')->latest()->simplePaginate(5);

        return view('jobs.index', ['jobs' => $jobs]);
    }
    public function create()
    {
        return view('jobs.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'min:3'],
            'salary' => ['required'],
            'company' => ['required'],
        ]);

        $job = Job::create([
            'employer_id' => 1,
            'title' => $request->input('title'),
            'salary' => $request->input('salary'),
            'company' => $request->input('company'),
        ]);

        Mail::to($job->employer->user)->send(
            new Jobposted($job)
            );
        return redirect('/jobs');
    }
    public function show(Job $job)
    {
        return view('jobs.show', ['job' => $job]);
    }
    public function edit(Job $job)
    {
        return view('jobs.edit', ['job' => $job]);
    }
    public function update(Request $request, Job $job)
    {
        $request->validate([
            'title' => ['required', 'min:3'],
            'salary' => ['required'],
            'company' => ['required'],
        ]);

        $job->update([
            'title' => $request->input('title'),
            'salary' => $request->input('salary'),
            'company' => $request->input('company'),
        ]);

        return redirect('/jobs');
    }
    public function destroy(Job $job)
    {
        $job->delete();
        return redirect('/jobs');
    }
}
