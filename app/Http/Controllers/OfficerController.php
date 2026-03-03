<?php

namespace App\Http\Controllers;

use App\Models\Officer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OfficerController extends Controller
{
    public function index()
    {
        // tidak ambil kolom password
        $officers = Officer::select('id', 'name', 'email', 'phone')->get();

        return view('admin.officer', compact('officers'));
    }

    public function create()
    {
        return view('admin.officer_add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:officers,email',
            'phone' => 'required',
            'password' => 'required|min:6',
        ]);

        Officer::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password), // HASH PASSWORD
        ]);

        return redirect('/admin/officer')
                ->with('success_add', true);
    }

    public function destroy($id)
    {
        Officer::destroy($id);

        return back()->with('deleted', true);
    }
}
