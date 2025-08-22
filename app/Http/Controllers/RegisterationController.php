<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;

class RegisterationController extends Controller
{
    public function signup(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed',
        ]);

        // dd($request->all());
        // Create a new user

        try {
            User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

        } catch (\Exception $e) {
            dd($e->getMessage()); // Show database errors
        }
       
        return redirect()->route('index')->with('success', 'User created successfully.');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            return redirect()->intended(route('index'))
                ->with('success', 'Logged in successfully.');
        }else {
            // Redirect back with an error message
            return redirect()->back()->withErrors(['email' => 'Invalid credentials.']);
        }
    }
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('index')->with('success', 'Logged out successfully.');
    }
}  
