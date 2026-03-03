<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();
        return view('officer.category.index', compact('categories'));
    }

    public function create()
    {
        return view('officer.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return redirect()
            ->route('officer.category.index')
            ->with('success_add', true);
    }

    public function edit(Category $category)
    {
        return view('officer.category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $category->update([
            'name' => $request->name
        ]);

        return redirect()
            ->route('officer.category.index')
            ->with('success_update', true);
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('officer.category.index')
            ->with('success_delete', true);
    }
}
