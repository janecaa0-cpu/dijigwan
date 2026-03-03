<?php

namespace App\Http\Controllers\Borrower;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /*
    |-------------------------------------------------------
    | INDEX = Semua buku + optional filter
    |-------------------------------------------------------
    */
    public function index(Request $request)
    {
        $allCategories = Category::all();
        $category = null;

        $query = Book::query();

        // Filter berdasarkan category
        if ($request->filled('category')) {
            $category = Category::find($request->category);
            $query->where('category_id', $request->category);
        }

        // Search global
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('writer', 'like', '%' . $request->search . '%')
                  ->orWhere('publisher', 'like', '%' . $request->search . '%');
            });
        }

        $books = $query->latest()->get();

        return view('borrower.categories.index', compact(
            'allCategories',
            'books',
            'category'
        ));
    }

    /*
    |-------------------------------------------------------
    | SHOW = Buku berdasarkan category tertentu
    |-------------------------------------------------------
    */
    public function show(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $allCategories = Category::all();

        // Gunakan relasi model (lebih clean)
        $query = $category->books();

        // Search dalam category ini saja
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('writer', 'like', '%' . $request->search . '%')
                  ->orWhere('publisher', 'like', '%' . $request->search . '%');
            });
        }

        $books = $query->latest()->get();

        return view('borrower.categories.index', compact(
            'category',
            'allCategories',
            'books'
        ));
    }
}