<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function create()
    {
        // Show the login form
        return view('auth.login');
    }

    public function store(Request $request)
    {
        // Handle the registration logic
        $creds = $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($creds)) {
            throw ValidationException::withMessages([
                'email' => 'Email or password is incorrect.'
            ]);
        }

        $request->session()->regenerate();

        // Redirect or return a response
        return redirect('/');
    }

    public function destroy()
    {
        // Handle the logout logic
        Auth::logout();

        // Invalidate the session, redirect to home, etc.
        return redirect('/');
    }
}
