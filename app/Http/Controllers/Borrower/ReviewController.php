<?php

namespace App\Http\Controllers\Borrower;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Book;
use App\Models\Review;
use App\Models\Loan;

class ReviewController extends Controller
{
    public function store(Request $request, Book $book)
    {
        // ==============================
        // VALIDASI INPUT
        // ==============================
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // ==============================
        // AMBIL USER LOGIN
        // ==============================
        $user = Auth::user();
        if (!$user) {
            return back()->with('error', 'User not authenticated.');
        }

        $borrower = $user->borrower;
        if (!$borrower) {
            return back()->with('error', 'Borrower data not found.');
        }

        // ==============================
        // CEK BOOK SUDAH DIKEMBALIKAN
        // ==============================
        $hasReturned = Loan::where('borrower_id', $borrower->id)
            ->where('book_id', $book->id)
            ->where('status', 'returned')
            ->exists();

        if (!$hasReturned) {
            return back()->with(
                'error',
                'You must return the book before reviewing.'
            );
        }

        // ==============================
        // SIMPAN REVIEW
        // ==============================
        // borrower_id otomatis dari peminjam login
        Review::updateOrCreate(
            [
                'book_id' => $book->id,
                'borrower_id' => $borrower->id, // ✔ penting supaya nama muncul
            ],
            [
                'user_id' => $user->id, // optional, track user login
                'rating' => $request->rating,
                'comment' => $request->comment,
                'status' => 'hidden', // admin approve nanti
            ]
        );

        // ==============================
        // SUCCESS MESSAGE
        // ==============================
        return back()->with(
            'success',
            'Your review sent! Waiting admin approval.'
        );
    }
}