<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\User;

class HomeController extends Controller{
    public function home()
    {
        if(Auth::User()->role == '1')
            {
                return view('home');
            }else if(Auth::User()->role == '2')
            {
                return view('admin/home');
            }
    }
}