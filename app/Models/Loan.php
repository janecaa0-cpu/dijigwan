<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Book;
use App\Models\Borrower;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'borrower_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'reject_reason',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */

    // 📚 Relasi ke Book
    public function book()
    {
        return $this->belongsTo(Book::class)
            ->withDefault();
    }

    // 👤 Relasi ke Borrower (INI YANG DIPERBAIKI)
    public function borrower()
    {
        return $this->belongsTo(Borrower::class, 'borrower_id')
            ->withDefault();
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER STATUS
    |--------------------------------------------------------------------------
    */

    // cek apakah sudah dikembalikan
    public function isReturned()
    {
        return $this->status === 'returned';
    }

    // cek apakah terlambat
    public function isOverdue()
    {
        return !$this->return_date && now()->gt($this->due_date);
    }
}