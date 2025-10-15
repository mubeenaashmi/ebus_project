<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function showRegister(){ return view('auth.register'); }
    public function showLogin(){ return view('auth.login'); }

    public function register(Request $r)
    {
        $r->validate([
            'name'=>'required', 'email'=>'required|email|unique:users', 'password'=>'required|min:6'
        ]);
        $user = User::create([
            'name'=>$r->name,
            'email'=>$r->email,
            'password'=>Hash::make($r->password),
            'is_driver'=> $r->has('is_driver') ? true : false,
        ]);
        Auth::login($user);
        return redirect()->route('home');
    }

    public function login(Request $r)
    {
        $credentials = $r->validate(['email'=>'required|email','password'=>'required']);
        if(Auth::attempt($credentials)){
            $r->session()->regenerate();
            return redirect()->intended(route('home'));
        }
        return back()->withErrors(['email'=>'Invalid credentials']);
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        return redirect()->route('home');
    }
}