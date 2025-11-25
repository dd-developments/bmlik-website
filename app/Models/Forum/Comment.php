<?php

namespace App\Models\Forum;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    protected $fillable = [
        'post_id','user_id','author_name','author_email','content','parent_id','approved'
    ];

    public function post(): BelongsTo { return $this->belongsTo(Post::class); }
    public function parent(): BelongsTo { return $this->belongsTo(Comment::class, 'parent_id'); }
    public function children(): HasMany { return $this->hasMany(Comment::class, 'parent_id'); }
    public function author(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
}
