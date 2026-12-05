<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $fillable = [
        'user_id',
        'post_id',
        'contenu',
    ];

    // Un commentaire appartient à un utilisateur
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Un commentaire appartient à un article
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}