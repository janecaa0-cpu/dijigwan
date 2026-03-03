<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Borrower;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'required|string|max:20',
            'password' => 'required|min:6|confirmed',
        ]);

        DB::beginTransaction();

        try {

            // Buat user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'password' => Hash::make($request->password),
                'role' => 'borrower',
            ]);

            // Buat borrower
            Borrower::create([
    'user_id' => $user->id,
    'name' => $request->name,
    'email' => $request->email,
    'phone' => $request->phone_number,
    'password' => Hash::make($request->password),
]);


            DB::commit();

            // ❌ TIDAK AUTO LOGIN DULU
            return redirect()->route('login')
                ->with('success', 'Registrasi berhasil. Silakan login.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }
}
