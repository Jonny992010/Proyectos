<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Users; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function index()
    {
        if(Auth::check()){
            if(Auth::User()->role == '2')
            {
                $users = Users::all(); 
                return view('admin.users.index', compact('users'));
            }
        }
        return redirect('login')->withSuccess('No tienes acceso a esta pagina');
    }

    public function create()
    {
        return view('admin.users.crear');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            'role' => 'required'
        ]);
        Users::create([ 
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        return redirect()->route('admin.users.index')->with('success', 'Usuario Creado con exito.');
    }

    public function edit(Users $users)
    {
        return view('admin.users.edit', compact('users'));
    }
    
    public function update(Request $request, Users $users)
    {
        $request->validate([
            'name' => 'required|string|max:80',
            'email' => 'required|string|max:80,' . $users->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:1,2',
        ]); 

        $users->name = $request->name;
        $users->email = $request->email;

        if ($request->filled('password')) {
            $users->password = Hash::make($request->password);
        }

        $users->role = $request->role;
        $users->save();

        return redirect()->action([UsersController::class, 'index']);
    }


    public function destroy(Users $user)
    {
        $user->delete();
        return redirect()->action([UsersController::class, 'index'])->with('success', 'User Eliminado con Exito.');
    }


    public function show(Users $user)
    {
        if(Auth::check()){
            if(Auth::User()->role == '2')
            {
                return view('admin.users.ver', compact('user'));
            }
        }
        return redirect('login')->withSuccess('No tienes acceso a esta pagina');
    }
}