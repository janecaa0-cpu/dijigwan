<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Borrower extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'password'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviews()
    {
        return $this->hasMany(\App\Models\Review::class, 'borrower_id', 'id');
    }
}