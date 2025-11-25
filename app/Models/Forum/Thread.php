<?php

namespace App\Models\Forum;

use App\Models\User;
use Database\Factories\Forum\ThreadFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Thread extends Model
{
    /** @use HasFactory<ThreadFactory> */
    use HasFactory, InteractsWithMedia;

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'thread_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('main')
            ->singleFile()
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

    public function coverUrl(?string $conversion = 'thumb'): string
    {
        // 1) Thread main
        if ($media = $this->getFirstMedia('main')) {
            return $conversion ? $media->getUrl($conversion) : $media->getUrl();
        }

        // 2) Eerste post main
        $firstPost = $this->posts()->orderBy('created_at')->first();
        if ($firstPost && ($media = $firstPost->getFirstMedia('main'))) {
            return $conversion ? $media->getUrl($conversion) : $media->getUrl();
        }

        // 3) Category icon
        if ($this->category && ($media = $this->category->getFirstMedia('icon'))) {
            return $conversion ? $media->getUrl($conversion) : $media->getUrl();
        }

        // 4) Fallback placeholder
        return asset('images/placeholder.jpg');
    }

    public function teaser(int $limit = 180): string
    {
        // Neem content van de eerste post als teaser
        $firstPost = $this->posts()->orderBy('created_at')->first();

        $text = $firstPost?->content ?: $this->title;
        $text = strip_tags($text);
        $text = preg_replace('/\s+/', ' ', $text);

        return Str::limit(trim($text), $limit);
    }

    /** Quick URL naar het publieke forum-topic */
    public function publicUrl(): string
    {
        // TeamTeaTime gebruikt /thread/{thread}/{slug?}. Slug aanwezig? prima, anders enkel id.
        $slug = Str::slug($this->title ?? '');
        return url("/forum/thread/{$this->id}" . ($slug ? "/{$slug}" : ''));
    }
}
