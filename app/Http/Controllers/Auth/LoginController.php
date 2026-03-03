<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        // LOGIN ADMIN / USER
        if (Auth::guard('web')->attempt($request->only('email','password'))) {
            $request->session()->regenerate();
            return redirect('/admin/dashboard');
        }

        // LOGIN OFFICER
        if (Auth::guard('officer')->attempt($request->only('email','password'))) {
            $request->session()->regenerate();
            return redirect('/officer/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        Auth::guard('officer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
