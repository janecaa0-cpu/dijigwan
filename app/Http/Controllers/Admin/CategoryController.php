<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /* LIST CATEGORY */
    public function index()
    {
        $categories = Category::all();
        return view('admin.category.index', compact('categories'));
    }

    /* FORM CREATE */
    public function create()
    {
        return view('admin.category.create');
    }

    /* SAVE CATEGORY */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($validated);

        return redirect()
            ->route('admin.category.index')
            ->with('success_add', true);
    }

    /* FORM EDIT */
    public function edit(Category $category)
    {
        return view('admin.category.edit', compact('category'));
    }

    /* UPDATE CATEGORY */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update($validated);

        return redirect()
            ->route('admin.category.index')
            ->with('success_update', true);
    }

    /* DELETE CATEGORY */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('admin.category.index');
    }
}
