<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    /**
     * Menampilkan daftar loan
     */
    public function index()
    {
        $loans = Loan::with(['book', 'borrower'])->get();

        return view('admin.loan.index', compact('loans'));
    }

    /**
     * Menampilkan detail loan
     */
    public function show(Loan $loan)
    {
        $loan->load(['book', 'borrower']);

        return view('admin.loan.show', compact('loan'));
    }

    /**
     * Pengembalian buku
     */
    public function returnBook(Loan $loan)
    {
        // cegah return dua kali
        if ($loan->status === 'Returned') {
            return redirect()->back()
                ->with('success', 'Buku sudah dikembalikan sebelumnya');
        }

        DB::transaction(function () use ($loan) {

            // update data loan
            $loan->update([
                'return_date' => now(),
                'status' => 'Returned',
            ]);

            // tambah stok buku jika ada
            if ($loan->book) {
                $loan->book->increment('stock');
            }
        });

        return redirect()->back()
            ->with('success', 'Buku berhasil dikembalikan');
    }
}
