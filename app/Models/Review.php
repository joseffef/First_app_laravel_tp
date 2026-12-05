<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'stars',
        'comment',
    ];

    // Un avis appartient à un produit
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Un avis appartient à un utilisateur (facultatif)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}