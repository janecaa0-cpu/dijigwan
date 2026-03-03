<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $table = 'favorites';

    protected $fillable = [
        'user_id',
        'book_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    // Favorite milik 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Favorite milik 1 Book
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}