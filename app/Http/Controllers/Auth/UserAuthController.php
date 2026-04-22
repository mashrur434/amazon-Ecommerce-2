<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


    class UserAuthController extends Controller
{
    // SHOW login page
    public function showLogin()
    {
        return view('auth.login'); // or auth.login
    }

    // SHOW register page
    public function showRegister()
    {
        return view('auth.register'); // or auth.register
    }

    // HANDLE register form
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

    if (Auth::attempt([
        
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ])) {
             return redirect('/user/dashboard');
}

        return back()->withErrors(['Invalid user credentials']);
    }

    // HANDLE login form
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
        return redirect('/profile');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials'
        ]);
   
    }
    

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
