<?php

namespace App\Http\Controllers\Borrower;

use App\Http\Controllers\Controller;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('borrower.dashboard', compact('categories'));
    }
}