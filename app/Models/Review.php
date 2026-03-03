<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Book;
use App\Models\Borrower;

class Review extends Model
{
    protected $table = 'reviews';

    protected $fillable = [
        'book_id',
        'borrower_id',   // pakai borrower_id untuk relasi ke Borrower
        'rating',
        'comment',
        'status',
    ];

    /**
     * Relasi ke Book
     */
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id', 'id');
    }

    /**
     * Relasi ke Borrower
     */
    public function borrower()
{
    // borrower_id di reviews → id di borrowers
    return $this->belongsTo(Borrower::class, 'borrower_id', 'id')
                ->withDefault(['name' => '-']);
}
}