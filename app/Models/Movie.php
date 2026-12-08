<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    protected $fillable = [
        "title", 
        "description", 
        "thumbnail", 
        "video_url", 
        "slug", 
        "category_id", 
        "is_featured", 
        "year", 
        "duration",
        "status",
        "rating",
        "tags",
        "director",
        "cast",
        // New Streamit fields
        "trailer_url",
        "trailer_type",
        "is_series",
        "season_count",
        "episode_count",
        "publish_date",
        "video_quality",
        "download_url",
        "imdb_id",
        "tmdb_id",
        "view_count",
        "runtime"
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'year' => 'integer',
        'duration' => 'integer',
        'rating' => 'integer',
        'is_series' => 'boolean',
        'season_count' => 'integer',
        'episode_count' => 'integer',
        'view_count' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function movieLists(): HasMany
    {
        return $this->hasMany(MovieList::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    // Helper to get average rating
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    // Helper to get YouTube embed URL
    public function getTrailerEmbedUrlAttribute()
    {
        if (!$this->trailer_url) return null;
        
        if ($this->trailer_type === 'youtube') {
            // Extract video ID from various YouTube URL formats
            preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $this->trailer_url, $matches);
            return isset($matches[1]) ? 'https://www.youtube.com/embed/' . $matches[1] . '?autoplay=0' : null;
        }
        
        if ($this->trailer_type === 'vimeo') {
            // Extract video ID from Vimeo URL
            preg_match('/vimeo\.com\/(\d+)/', $this->trailer_url, $matches);
            return isset($matches[1]) ? 'https://player.vimeo.com/video/' . $matches[1] : null;
        }
        
        return null;
    }
}
