<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


    class AdminAuthController extends Controller
{
    // SHOW login page
    public function showAdminLogin()
    {
        return view('admin.login'); // or auth.login
    }

    // SHOW register page
    public function showAdminRegister()
    {
        return view('admin.register'); // or auth.register
    }

    // HANDLE register form
     public function register(Request $request)
{
// validation
$request->validate([
'name' => 'required|string|max:255',
'email' => 'required|email|unique:users',
'password' => 'required|min:6',
]);


// create admin
$admin = User::create([
'name' => $request->name,
'email' => $request->email,
'password' => Hash::make($request->password),
'role' => 'admin',
]);

Auth::login($admin);


return redirect('/admin');
;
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
        return redirect('/admin/dashboard');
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
