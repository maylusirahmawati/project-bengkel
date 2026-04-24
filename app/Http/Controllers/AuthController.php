<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'pelanggan'
        ]);
            
        return redirect('/login')->with('success','Registrasi berhasil');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        if(Auth::attempt($request->only('email','password'))){

            $role = Auth::user()->role;

            if($role == 'admin'){
                return redirect('/admin/dashboard');
            } 
            elseif($role == 'mekanik'){
                return redirect('/mekanik/dashboard');
            } 
            elseif($role == 'pelanggan'){
                  return redirect('/pendaftaran/create');
            }
        }

        return back()->with('error','Email atau password salah');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
