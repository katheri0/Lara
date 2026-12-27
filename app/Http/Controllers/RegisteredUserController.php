<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store()
    {
        // validate the form
        $attributes = request()->validate([
            'first_name' => ['required'],
            'last_name' => 'required',
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);
        // create and save the user
        $user = User::create($attributes);
        // sign the user in
        Auth::login($user);
        // redirect
        return redirect('/')->with('success', 'Your account has been created');
    }
}
