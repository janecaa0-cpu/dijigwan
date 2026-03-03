<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Exports\LoanReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    /**
     * Halaman report
     */
    public function index()
    {
        // Ambil data loan + relasi
        $loans = Loan::with(['book', 'borrower'])
                        ->orderByDesc('id') // data terbaru di atas
                        ->get();

        return view('admin.report.index', compact('loans'));
    }

    /**
     * Export report ke Excel
     */
    public function export()
    {
        return Excel::download(
            new LoanReportExport,
            'loan_report.xlsx'
        );
    }
}
