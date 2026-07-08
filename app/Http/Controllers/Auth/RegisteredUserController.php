<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function create()
    {
        // Show the registration form
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // Handle the registration logic
        $validatedUser = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => ['required', 'string', 'confirmed', Password::min(6)],
        ]);

        $validatedEmployer = $request->validate([
            'employer_name' => 'required|string|max:255',
            'employer_logo' => ['required', File::types(['jpg', 'png', 'jpeg', 'webp'])->max(1024)],
        ]);

        // Validate and create the user, etc.
        $user = User::create($validatedUser);

        $logoUrl = $request['employer_logo']->store('logos', 'public');
        $user->employer()->create([
            'name' => $validatedEmployer['employer_name'],
            'logo' => $logoUrl,
        ]);

        Auth::login($user);

        // Redirect or return a response
        return redirect('/');
    }
}
