<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;   // ⬅️ WAJIB TAMBAH INI

class AboutController extends Controller
{
    public function index()
    {
        $categories = Category::all();   // ⬅️ ambil data category

        return view('about', compact('categories'));  // ⬅️ kirim ke view
    }
}