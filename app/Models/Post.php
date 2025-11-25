<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'published', 'published_at',
        'views', 'author_id', 'category_id'
    ];

    protected $casts = [
        'published'    => 'boolean',
        'published_at' => 'datetime',
    ];

    /**
     * Laat Laravel matchen via slug ipv id.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Relaties
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Published scope
     */
    public function scopePublished($query)
    {
        return $query
            ->where('published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Thumbnail/cover URL
     * - $size = 'thumb' of 'full'
     * - Fallback afbeelding als er geen cover is
     */
    public function coverUrl(string $size = 'cover'): string
    {
        $basePath = public_path("images/posts/{$this->id}");

        // mogelijks .jpg of .png
        $candidates = [
            "{$basePath}/{$size}.jpg",
            "{$basePath}/{$size}.jpeg",
            "{$basePath}/{$size}.png",
            "{$basePath}/{$size}.webp",
        ];

        foreach ($candidates as $file) {
            if (file_exists($file)) {
                return asset("images/posts/{$this->id}/{$size}." . pathinfo($file, PATHINFO_EXTENSION));
            }
        }

        // Fallback (zet zelf een default)
        return asset('images/defaults/post-fallback.jpg');
    }

    /**
     * Korte teaser uit content
     */
    public function teaser(int $limit = 160): string
    {
        if ($this->excerpt) {
            return Str::limit(strip_tags($this->excerpt), $limit);
        }

        return Str::limit(strip_tags($this->content), $limit);
    }

    /**
     * Publieke URL naar de post
     */
    public function publicUrl(): string
    {
        return route('posts.show', $this->slug);
    }
}
