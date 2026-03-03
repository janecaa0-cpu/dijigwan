<?php

namespace App\Http\Controllers\Borrower;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Review;
use App\Models\Borrower;

class BookController extends Controller
{
    /**
     * Ambil borrower dari user login
     */
    private function getBorrower()
    {
        return Borrower::where('user_id', Auth::id())
            ->firstOrFail();
    }

    /**
     * ==========================================
     * DETAIL BUKU
     * ==========================================
     */
    public function show(Book $book)
    {
        $borrower = $this->getBorrower();
        $user = Auth::user();

        // Cek favorit
        $isFavorited = DB::table('favorites')
            ->where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->exists();

        // Cek apakah pernah pinjam
        $hasBorrowed = Loan::where('borrower_id', $borrower->id)
            ->where('book_id', $book->id)
            ->exists();

        // Cek sudah return
        $hasReturned = Loan::where('borrower_id', $borrower->id)
            ->where('book_id', $book->id)
            ->where('status', 'returned')
            ->exists();

        // Boleh review hanya jika sudah returned
        $canReview = $hasReturned;

        // ===============================
        // REVIEW PUBLIK (HANYA SHOW)
        // ===============================
        $reviews = Review::with('borrower.user')
            ->where('book_id', $book->id)
            ->where('status', 'show')
            ->latest()
            ->get();

        // ===============================
        // REVIEW USER SENDIRI
        // ===============================
        $myReview = Review::where('book_id', $book->id)
            ->where('borrower_id', $borrower->id)
            ->first();

        return view('user.book_detail', compact(
            'book',
            'isFavorited',
            'hasBorrowed',
            'hasReturned',
            'canReview',
            'reviews',
            'myReview'
        ));
    }

    /**
     * ==========================================
     * TOGGLE FAVORITE
     * ==========================================
     */
    public function toggleFavorite(Book $book)
    {
        $user = Auth::user();

        $exists = DB::table('favorites')
            ->where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->exists();

        if ($exists) {
            DB::table('favorites')
                ->where('user_id', $user->id)
                ->where('book_id', $book->id)
                ->delete();
        } else {
            DB::table('favorites')->insert([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back();
    }

    /**
     * ==========================================
     * KOLEKSI FAVORIT
     * ==========================================
     */
    public function collections()
    {
        $books = Book::join('favorites', 'books.id', '=', 'favorites.book_id')
            ->where('favorites.user_id', Auth::id())
            ->select('books.*')
            ->get();

        return view('borrower.collections.index', compact('books'));
    }

    /**
     * ==========================================
     * PINJAM BUKU
     * ==========================================
     */
    public function borrow(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:borrow_date',
        ]);

        $borrower = $this->getBorrower();
        $book = Book::findOrFail($request->book_id);

        if ($book->stock <= 0) {
            return back()->with('error', 'Stock not available.');
        }

        $existingLoan = Loan::where('book_id', $book->id)
            ->where('borrower_id', $borrower->id)
            ->whereIn('status', ['pending', 'approved', 'borrowing'])
            ->first();

        if ($existingLoan) {
            return back()->with('error', 'You already borrowed this book.');
        }

        Loan::create([
            'book_id' => $book->id,
            'borrower_id' => $borrower->id,
            'borrow_date' => $request->borrow_date,
            'due_date' => $request->due_date,
            'status' => 'pending',
        ]);

        return redirect()->route('borrower.loans.index')
                         ->with('success', 'Borrow request sent!');
    }

    /**
     * ==========================================
     * SEMUA PINJAMAN USER
     * ==========================================
     */
    public function loans()
    {
        $borrower = $this->getBorrower();

        $loans = Loan::with(['book','borrower.user'])
            ->where('borrower_id', $borrower->id)
            ->latest()
            ->get();

        return view('borrower.loans.index', compact('loans'));
    }

    /**
     * ==========================================
     * DETAIL PINJAMAN
     * ==========================================
     */
    public function loanDetail(Loan $loan)
    {
        $borrower = $this->getBorrower();

        if ($loan->borrower_id !== $borrower->id) {
            abort(403);
        }

        $loan->load(['book','borrower.user']);

        return view('borrower.loans.show', compact('loan'));
    }
}