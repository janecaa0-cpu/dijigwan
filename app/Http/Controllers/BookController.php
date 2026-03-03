<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category; // ⬅ TAMBAHAN
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /* ===============================
       LIST BOOK
    =============================== */
    public function index()
    {
        $books = Book::with('category')->latest()->get();
        return view('admin.book', compact('books'));
    }

    /* ===============================
       FORM CREATE
    =============================== */
    public function create()
    {
        $categories = Category::all(); // ⬅ AMBIL CATEGORY
        return view('admin.book_create', compact('categories'));
    }

    /* ===============================
       STORE BOOK
    =============================== */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'writer' => 'required',
            'publisher' => 'required',
            'category_id' => 'required|exists:categories,id', // ⬅ TAMBAHAN
            'year' => 'required|numeric',
            'isbn' => 'required',
            'stock' => 'required|numeric',
            'description' => 'nullable',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        /* upload cover */
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')
                ->store('covers', 'public');
        }

        Book::create($data);

        return redirect()
            ->route('admin.book.index')
            ->with('success', 'create-success');
    }

    /* ===============================
       DETAIL BOOK
    =============================== */
    public function show($id)
    {
        $book = Book::with('category')->findOrFail($id);
        return view('admin.book_detail', compact('book'));
    }

    /* ===============================
       UPDATE DATA
    =============================== */
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $data = $request->validate([
            'title' => 'required',
            'writer' => 'required',
            'publisher' => 'required',
            'category_id' => 'required|exists:categories,id', // ⬅ TAMBAHAN
            'year' => 'required|numeric',
            'isbn' => 'required',
            'stock' => 'required|numeric',
            'description' => 'nullable',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        /* replace cover */
        if ($request->hasFile('cover')) {

            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }

            $data['cover'] = $request->file('cover')
                ->store('covers', 'public');
        }

        $book->update($data);

        return redirect()
            ->route('admin.book.index')
            ->with('success', 'edit-success');
    }

    /* ===============================
       DELETE BOOK
    =============================== */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()
            ->route('admin.book.index')
            ->with('success', 'delete-success');
    }
}