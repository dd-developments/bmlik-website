<?php

namespace App\Models\Forum;

use App\Models\User;
use Database\Factories\Forum\PostFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'author_id','category_id','title','slug','content',
        'published','published_at','cover_image'
    ];


    protected $casts = [
        'published'    => 'bool',
        'published_at' => 'datetime',
    ];

    // Relaties
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function comments(): HasMany { return $this->hasMany(Comment::class); }

    // Scopes
    public function scopePublished($q) {
        return $q->where('published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    // Helpers
    public function publicUrl(): string { return route('posts.show', $this->slug); }

    public function coverUrl(): string
    {
        // mediamanager kan dit later overnemen
        if ($this->cover_image) {
            return Str::startsWith($this->cover_image, ['http://','https://'])
                ? $this->cover_image
                : asset('storage/'.$this->cover_image);
        }
        return asset('images/placeholder-cover.jpg');
    }

    public function teaser(int $len = 180): string
    {
        return Str::limit(strip_tags($this->content ?? ''), $len);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function thread(): BelongsTo
    {
        return $this->belongsTo(Thread::class, 'thread_id');
    }

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('main')
            ->singleFile()
            ->acceptsFile(fn($file) => in_array($file->mimeType, ['image/jpeg', 'image/png', 'image/webp']))
            ->useDisk('public');

        $this
            ->addMediaCollection('icon')
            ->singleFile()
            ->useDisk('public');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->fit(Fit::Crop, 300, 300)
            ->nonQueued();
    }
}
