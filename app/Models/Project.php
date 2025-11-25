<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title','slug','excerpt','body','cover_image','pdf_url','external_url','status','published_at',
    ];

    protected $casts = [
        'status' => 'int',
        'published_at' => 'datetime',
    ];

    // Scopes
    public function scopePublished($q)
    {
        return $q->where('status', 1)
            ->when(app()->environment('production'), fn($qq) => $qq->whereNotNull('published_at')->where('published_at','<=', now()));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
