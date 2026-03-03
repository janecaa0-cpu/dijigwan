<?php

namespace App\Exports;

use App\Models\Loan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LoanReportExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
     * Ambil hanya loan yang sudah returned
     */
    public function collection()
    {
        return Loan::with(['book', 'borrower'])
            ->where('status', 'returned') // hanya laporan selesai
            ->latest() // urut terbaru dulu
            ->get()
            ->map(function ($loan) {
                return [
                    'ID'           => $loan->id,
                    'Title'        => $loan->book->title ?? '-',
                    'Name'         => $loan->borrower->name ?? '-',
                    'Email'        => $loan->borrower->email ?? '-',
                    'Borrow Date'  => $loan->borrow_date
                        ? $loan->borrow_date->format('Y-m-d')
                        : '-',
                    'Due Date'     => $loan->due_date
                        ? $loan->due_date->format('Y-m-d')
                        : '-',
                    'Return Date'  => $loan->return_date
                        ? $loan->return_date->format('Y-m-d')
                        : '-',
                ];
            });
    }

    /**
     * Header Excel
     */
    public function headings(): array
    {
        return [
            'ID',
            'Title',
            'Name',
            'Email',
            'Borrow Date',
            'Due Date',
            'Return Date',
        ];
    }
}
