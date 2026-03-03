<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /* ======================
       LIST BOOK
    ====================== */
    public function index()
    {
        $books = Book::with('category')->latest()->get();
        return view('officer.book.index', compact('books'));
    }

    /* ======================
       FORM CREATE
    ====================== */
    public function create()
    {
        $categories = Category::all();
        return view('officer.book.create', compact('categories'));
    }

    /* ======================
       STORE BOOK
    ====================== */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required',
            'writer'      => 'required',
            'publisher'   => 'required',
            'category_id' => 'required|exists:categories,id',
            'year'        => 'required|numeric',
            'isbn'        => 'required',
            'stock'       => 'required|numeric',
            'description' => 'nullable',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')
                ->store('covers', 'public');
        }

        Book::create($data);

        return redirect()
            ->route('officer.book.index')
            ->with('created', true);
    }

    /* ======================
       DETAIL BOOK
    ====================== */
    public function show(Book $book)
    {
        $book->load('category'); // pastikan relasi terbaca
        return view('officer.book.show', compact('book'));
    }

    /* ======================
       FORM EDIT
    ====================== */
    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('officer.book.edit', compact('book', 'categories'));
    }

    /* ======================
       UPDATE BOOK
    ====================== */
    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'       => 'required',
            'writer'      => 'required',
            'publisher'   => 'required',
            'category_id' => 'required|exists:categories,id',
            'year'        => 'required|numeric',
            'isbn'        => 'required',
            'stock'       => 'required|numeric',
            'description' => 'nullable',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('cover')) {

            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }

            $data['cover'] = $request->file('cover')
                ->store('covers', 'public');
        }

        $book->update($data);

        return redirect()
            ->route('officer.book.index')
            ->with('updated', true);
    }

    /* ======================
       DELETE BOOK
    ====================== */
    public function destroy(Book $book)
    {
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()
            ->route('officer.book.index')
            ->with('deleted', true);
    }
}