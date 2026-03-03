<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Book;

class FavoriteController extends Controller
{
    public function toggle($bookId)
    {
        $user = Auth::user();

        // toggle favorite
        $user->favoriteBooks()->toggle($bookId);

        return back();
    }
}