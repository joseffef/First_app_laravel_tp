<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;
class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'titre',
        'contenu',
        'slug',
    ];

    // Génère un slug unique à partir d'un titre : "Mon Premier Post" => "mon-premier-post"
    public static function generateSlug(string $titre): string
    {
        $base = Str::slug($titre) ?: 'post';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;   // mon-premier-post-2, -3, ...
        }

        return $slug;
    }

    // URL du bouton edit
    public function editUrl(): string
    {
        return route('posts.edit', $this);
    }
    public function visitUrl(): string
{
    return route('posts.show', $this);
}

    // Les URL utilisent le slug au lieu de l'id
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'post_tag')
                    ->withTimestamps();
    }
}
