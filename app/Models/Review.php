<?php
// app/Models/Review.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    // Tabel reviews hanya punya created_at (lihat migration), tidak ada updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id', 'product_id', 'rating', 'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // ── Scopes untuk analisis sentimen ──────────────────────────
    public function scopePositive($query)
    {
        return $query->whereIn('rating', [4, 5]);
    }

    public function scopeNeutral($query)
    {
        return $query->where('rating', 3);
    }

    public function scopeNegative($query)
    {
        return $query->whereIn('rating', [1, 2]);
    }
}
