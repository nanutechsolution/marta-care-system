<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Post extends Model
{
    public const CATEGORIES = [
        'kegiatan' => 'Kegiatan',
        'program' => 'Program',
        'pengumuman' => 'Pengumuman',
        'artikel' => 'Artikel',
    ];

    protected $fillable = [
        'slug', 'title', 'category', 'body', 'excerpt', 'seo_title', 'seo_description',
        'cover_path', 'gallery', 'views_count', 'status', 'published_at', 'author_id',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')->where('published_at', '<=', now());
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? 'Artikel';
    }

    public function excerptText(int $limit = 170): string
    {
        if ($this->excerpt) {
            return $this->excerpt;
        }

        return Str::limit(strip_tags($this->body ?? ''), $limit);
    }

    public function metaDescription(): string
    {
        return $this->seo_description ?: $this->excerptText(160);
    }

    public function recordViewOncePerSession(): void
    {
        $key = 'post_viewed_'.$this->getKey();

        if (! session($key)) {
            session([$key => true]);
            $this->increment('views_count');
        }
    }

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'gallery' => 'array',
            'views_count' => 'integer',
        ];
    }
}
