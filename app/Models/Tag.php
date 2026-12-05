<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $fillable = [
        'nom',
        'description',
    ];

    // Un tag peut être associé à plusieurs articles
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'post_tag')
                    ->withTimestamps();
    }
}