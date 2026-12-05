<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'nom',
        'description',
    ];

    // Une catégorie peut avoir plusieurs articles
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    // Une catégorie peut avoir plusieurs produits
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}