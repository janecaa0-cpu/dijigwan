<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowerController extends Controller
{
    public function index()
    {
        $borrowers = Borrower::all();
        return view('admin.borrower', compact('borrowers'));
    }

    public function create()
    {
        return view('admin.borrower_add');
    }

    public function store(Request $request)
    {
        Borrower::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $request->password,
        ]);

        return redirect('/admin/borrower')
                ->with('success_add', true);
    }

    public function destroy($id)
    {
        Borrower::destroy($id);

        return back()->with('deleted', true);
    }
}

