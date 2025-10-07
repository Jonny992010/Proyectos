<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function registration()
    {
        if(Auth::check()){
            if(Auth::User()->role == '2')
            {
                return view('auth.registration');
            }
        }
        return redirect('login')->withSuccess('No tienes acceso a esta pagina');
    }

    public function postLogin(Request $request)
    {
        $request->validate([
        'email' => 'required',
        'password' => 'required',
        ]);
        
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) 
        {
        /*return redirect()->intended('home')
        ->withSuccess('Acceso correcto');*/
            if(Auth::User()->role == '1')
            {
                return redirect()->intended('home')
                ->withSuccess('Acceso correcto');
            }else if(Auth::User()->role == '2')
            {
                return redirect()->intended('admin.home')
                ->withSuccess('Acceso correcto');
            }
        }
        return redirect("login")->withSuccess('Los datos de acceso no son correctos');
    }
    public function postRegistration(Request $request)
    { 
        $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users', 
        'password' => 'required|min:6',
        ]);
        
        
        $data =[
            'name'=>$request->name,
            'email'=>$request->email,
            'role'=>$request->role,
            'password'=>Hash::make($request->password),
        ];

        $user = User::create($data);

        if($user){
            Auth::login($user);
            return redirect("/users")->withSuccess('Te has registrado 
        exitosamente');
        }
        return redirect("registration")->withSuccess($request->errors());
    }
    
    public function home()
    {
        if(Auth::check()){
            if(Auth::User()->role == '1')
            {
                return view('home');
            }else if(Auth::User()->role == '2')
            {
                return view('admin.home');
            }
        }
        return redirect('login')->withSuccess('No tienes acceso a esta pagina');
    }

//  public function create(array $data)
//         {
//             return User::create([
//                 'name'=>$data['name'],
//                 'email'=>$data['email'],
//                 'password'=> Hash::make($data['password'])

//             ]);
//         }
    public function logout(){
        Session::flush();
        Auth::logout();

        return redirect('login');
    }
    
}
