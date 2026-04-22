<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;

// class HomeController extends Controller
// {
//     /**
//      * Create a new controller instance.
//      *
//      * @return void
//      */
//     public function __construct()
//     {
//         $this->middleware('auth');
//     }

//     /**
//      * Show the application dashboard.
//      *
//      * @return \Illuminate\Contracts\Support\Renderable
//      */
//     public function index()
//     {
//         return view('home');
//     }
// }


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\products;
use App\Models\HotProducts;
use App\Models\Vegetables;
use App\Models\User;



class HomeController extends Controller
{
    public function index()
    {
        $hot_products = HotProducts::all(); 
        $products = products::all();      // Get all hot products from DB
        $vegetables = Vegetables::all();  // Get all vegetables from DB
        $users = User::all();  // Get all users from DB
        return view('home', compact('hot_products', 'products', 'vegetables', 'users'));
    }
}