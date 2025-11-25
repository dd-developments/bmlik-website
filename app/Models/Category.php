<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'parent_id',
    ];

    /**
     * Automatisch slug genereren als hij leeg is.
     */
    protected static function booted()
    {
        static::saving(function (Category $category) {
            if (blank($category->slug) && filled($category->title)) {
                $category->slug = Str::slug($category->title);
            }
        });
    }

    /**
     * Parent category (boom structuur)
     */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Child categories (boom structuur)
     */
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')
            ->orderBy('title');
    }

    /**
     * Posts in deze category
     */
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Route binding via slug (handig voor later /categories/{category:slug})
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Kleine helper voor een label/fallback in views.
     */
    public function label(): string
    {
        return $this->title ?: 'Algemeen';
    }
}
