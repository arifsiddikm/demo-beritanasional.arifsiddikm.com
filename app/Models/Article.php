<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'excerpt', 'content',
        'thumbnail', 'thumbnail_caption', 'status', 'is_featured', 'is_breaking',
        'views', 'source', 'source_url', 'meta_title', 'meta_description', 'published_at',
    ];

    protected $casts = [
        'is_featured'    => 'boolean',
        'is_breaking'    => 'boolean',
        'published_at'   => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($article) {
            if (!$article->slug) {
                $article->slug = Str::slug($article->title);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    // FIX: published_at cukup status=published saja, tanpa syarat tanggal ketat
    // karena saat input artikel baru kadang published_at belum terisi / null
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeBreaking($query)
    {
        return $query->where('is_breaking', true);
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            // Jika URL eksternal (http/https), langsung pakai tanpa di-wrap storage
            if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
                return $this->thumbnail;
            }
            // Jika path lokal, wrap dengan storage
            return asset('storage/' . $this->thumbnail);
        }
        return asset('images/placeholder.svg');
    }

    public function getReadingTimeAttribute(): int
    {
        $wordCount = str_word_count(strip_tags($this->content));
        return max(1, ceil($wordCount / 200));
    }

    public function getFormattedPublishedAtAttribute(): string
    {
        if (!$this->published_at) {
            return $this->created_at->locale('id')->isoFormat('D MMMM YYYY, HH:mm') . ' WIB';
        }
        return $this->published_at->locale('id')->isoFormat('D MMMM YYYY, HH:mm') . ' WIB';
    }

    public function incrementViews(): void
    {
        $this->increment('views');
    }
}
