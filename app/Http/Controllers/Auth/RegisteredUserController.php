<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required','string','max:255'],
            'last_name'  => ['required','string','max:255'],
            'username'   => ['required','string','min:3','max:18','regex:/^[a-zA-Z0-9_.]+$/','unique:users,username'],
            'email'      => ['required','string','lowercase','email','max:255','unique:'.User::class],
            'password'   => ['required', Rules\Password::defaults(), 'confirmed'],
            // 'bio' and 'avatar' optional
        ]);

        $user = User::create([
            'name'      => trim(($request->input('name') ?? '') ?: $validated['first_name'].' '.$validated['last_name']),
            'first_name'=> $validated['first_name'],
            'last_name' => $validated['last_name'],
            'username'  => $validated['username'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
        ]);

        // Fire the event for listeners (emails, etc.)
        event(new Registered($user));

        // IMPORTANT: DO NOT auto-login the user
        // Auth::login($user);  // <- remove/comment out

        // Send them to Login with a status flash message
        return redirect()
            ->route('login')
            ->with('status', 'Account created successfully. Please sign in.');
    }
}