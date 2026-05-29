<?php

namespace App\Models;

use App\Enums\BlogStatus;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'status',
        'published_at',
        'schedule_timezone',
        'is_published',
        'auto_approve_comments',
    ];

    protected function casts(): array
    {
        return [
            'status'                  => BlogStatus::class,
            'published_at'            => 'datetime',
            'is_published'            => 'boolean',
            'auto_approve_comments'   => 'boolean',
        ];
    }

    /**
     * Get published_at converted to the post's chosen timezone for display.
     */
    public function getScheduledAtLocalAttribute(): ?string
    {
        if (!$this->published_at) return null;
        $tz = $this->schedule_timezone ?? 'UTC';
        return $this->published_at->timezone($tz)->format('M d, Y H:i T');
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }

    #[Scope]
    protected function search(Builder $query, string $search): void
    {
        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('content', 'like', "%{$search}%")
              ->orWhere('excerpt', 'like', "%{$search}%");
        });
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'post_tag')->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->published_at 
            ? $this->published_at->format('M d, Y')
            : $this->created_at->format('M d, Y');
    }

    public function getReadingTimeAttribute(): int
    {
        $wordCount = str_word_count(strip_tags($this->content));
        $minutes = ceil($wordCount / 200); // Average reading speed: 200 words/minute
        return max(1, $minutes);
    }
}
