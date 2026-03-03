<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $table = 'books';

    protected $fillable = [
        'category_id',
        'cover',
        'title',
        'writer',
        'publisher',
        'year',
        'isbn',
        'stock',
        'description'
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTING
    |--------------------------------------------------------------------------
    */
    protected $casts = [
        'year' => 'integer',
        'stock' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Book belongs to Category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Book has many reviews
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Only show reviews with status = 'show'
     */
    public function visibleReviews(): HasMany
    {
        return $this->hasMany(Review::class)
                    ->where('status', 'show')
                    ->latest();
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    /**
     * Get full cover URL
     */
    public function getCoverUrlAttribute(): ?string
    {
        if (!$this->cover) {
            return null;
        }

        if (Storage::disk('public')->exists($this->cover)) {
            return asset('storage/' . $this->cover);
        }

        return null;
    }
}