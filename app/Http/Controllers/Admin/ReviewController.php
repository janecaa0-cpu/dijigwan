<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // constructor kosong, middleware cukup di route
    public function __construct()
    {
        // nothing here
    }

    // daftar semua review
    public function index()
    {
        $reviews = Review::with(['book', 'borrower'])->latest()->get();
        return view('admin.review.index', compact('reviews'));
    }

    // detail review
    public function show(Review $review)
    {
        $review->load(['book', 'borrower']);
        return view('admin.review.show', compact('review'));
    }

    // update status Show/Hide langsung dari toggle form
    public function toggleStatus(Request $request, Review $review)
    {
        $status = $request->input('status');

        if (!in_array($status, ['show', 'hidden'])) {
            return redirect()->route('admin.review.index')
                             ->with('success', 'Invalid status');
        }

        $review->status = $status;
        $review->save();

        return redirect()->route('admin.review.index')
                         ->with('success', "Review status has been updated to '".ucfirst($review->status)."'");
    }

    // hapus review
    public function destroy(Review $review)
    {
        $review->delete();
        return redirect()
            ->route('admin.review.index')
            ->with('success', 'Review removed successfully');
    }
}