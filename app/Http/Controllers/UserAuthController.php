<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


    class UserAuthController extends Controller
{
    // SHOW login page
    public function showUserLogin()
    {
        return view('auth.login'); // or auth.login
    }

    // SHOW register page
    public function showUserRegister()
    {
        return view('auth.register'); // or auth.register
    }

    public function register(Request $request)
{
// validation
$request->validate([
'name' => 'required|string|max:255',
'email' => 'required|email|unique:users',
'password' => 'required|min:6',
]);


// create user
$user = User::create([
'name' => $request->name,
'email' => $request->email,
'password' => Hash::make($request->password),
'role' => 'user',
]);


// optional: auto login after register
Auth::login($user);


 $request->session()->regenerate();

        return redirect()->route('profile');
    }

public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        // IMPORTANT FIX: do NOT force role here unless needed
        if (Auth::attempt($credentials)) {

    $request->session()->regenerate();

    if (session()->has('url.intended')) {
            $intended = session('url.intended');
            session()->forget('url.intended');

            return redirect($intended);
        }

    // merge logic here (store in DB ideally)

    session()->forget('cart');

    return redirect()->route('profile');
}

        return back()
            ->withErrors(['email' => 'Invalid email or password'])
            ->withInput();
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}