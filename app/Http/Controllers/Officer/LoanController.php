<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Exports\LoanReportExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class LoanController extends Controller
{
    /* =========================
       LOAN LIST
    ==========================*/
    public function index()
    {
        $loans = Loan::with(['book', 'borrower'])
            ->latest()
            ->get();

        return view('officer.loan.index', compact('loans'));
    }

    /* =========================
       SHOW DETAIL
    ==========================*/
    public function show(Loan $loan)
    {
        $loan->load(['book', 'borrower']);
        return view('officer.loan.show', compact('loan'));
    }

    /* =========================
       APPROVE LOAN
    ==========================*/
    public function approve(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Loan already processed.');
        }

        DB::transaction(function () use ($loan) {

            $loan->update([
                'status' => 'approved',
            ]);

            if ($loan->book && $loan->book->stock > 0) {
                $loan->book->decrement('stock');
            }
        });

        return redirect()
            ->route('officer.loan.index')
            ->with('success', 'Loan approved successfully.');
    }

    /* =========================
       REJECT LOAN
    ==========================*/
    public function reject(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Loan already processed.');
        }

        $loan->update([
            'status' => 'rejected',
        ]);

        return redirect()
            ->route('officer.loan.index')
            ->with('success', 'Loan rejected successfully.');
    }

    /* =========================
       BORROWING (BUKU DIAMBIL)
    ==========================*/
    public function borrowing(Loan $loan)
    {
        if ($loan->status !== 'approved') {
            return back()->with('error', 'Loan not approved yet.');
        }

        $loan->update([
            'status' => 'borrowing',
        ]);

        return redirect()
            ->route('officer.loan.index')
            ->with('success', 'Book picked up successfully.');
    }

    /* =========================
       RETURNED (BUKU KEMBALI)
    ==========================*/
    public function returned(Loan $loan)
    {
        if ($loan->status !== 'borrowing') {
            return back()->with('error', 'Book not currently borrowed.');
        }

        DB::transaction(function () use ($loan) {

            $loan->update([
                'status' => 'returned',
                'return_date' => now(),
            ]);

            if ($loan->book) {
                $loan->book->increment('stock');
            }
        });

        return redirect()
            ->route('officer.loan.index')
            ->with('success', 'Book returned successfully.');
    }

    /* =========================
       REPORT PAGE
    ==========================*/
    public function report()
    {
        $loans = Loan::with(['book', 'borrower'])
            ->where('status', 'returned')
            ->latest()
            ->get();

        return view('officer.loan.report', compact('loans'));
    }

    /* =========================
       EXPORT REPORT (EXCEL)
    ==========================*/
    public function exportReport()
    {
        return Excel::download(
            new LoanReportExport,
            'loan_report.xlsx'
        );
    }
}