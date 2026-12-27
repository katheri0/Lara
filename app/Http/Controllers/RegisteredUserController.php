<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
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
        // fire the registered event, verifying the email address
        // ev ent(new Registered($user));

        // sign the user in
        Auth::login($user);
        // redirect
        return redirect('/')->with('success', 'Your account has been created');
    }
}
