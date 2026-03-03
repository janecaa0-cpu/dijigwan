<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

use App\Models\User;
use App\Models\Borrower;

class AuthController extends Controller
{
    // =============================
    // FORM LOGIN
    // =============================
    public function loginForm()
    {
        return view('auth.login');
    }

    // =============================
    // PROSES LOGIN
    // =============================
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        // logout semua guard supaya tidak bentrok
        Auth::guard('web')->logout();
        Auth::guard('officer')->logout();

        // LOGIN ADMIN / BORROWER
        if (Auth::guard('web')->attempt(
            $request->only('email','password')
        )) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect('/admin/dashboard');
            }

            if (Auth::user()->role === 'borrower') {
                return redirect('/borrower/dashboard');
            }
        }

        // LOGIN OFFICER
        if (Auth::guard('officer')->attempt(
            $request->only('email','password')
        )) {
            $request->session()->regenerate();
            return redirect('/officer/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ]);
    }

    // =============================
    // FORM REGISTER
    // =============================
    public function registerForm()
    {
        return view('auth.register');
    }

    // =============================
    // PROSES REGISTER
    // =============================
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'required|string|max:20',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // SIMPAN USER
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'role' => 'borrower'
        ]);

        // SIMPAN BORROWER
        Borrower::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone_number,
            'password' => $user->password
        ]);

        // 🔥 AUTO LOGIN SETELAH REGISTER
        Auth::guard('web')->login($user);

        // regenerate session
        $request->session()->regenerate();

        // langsung masuk dashboard borrower
        return redirect('/borrower/dashboard');
    }

    // =============================
    // LOGOUT
    // =============================
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        Auth::guard('officer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
