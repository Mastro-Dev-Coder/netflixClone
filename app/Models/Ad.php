<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'image_url',
        'video_url',
        'click_url',
        'html_code',
        'position',
        'duration',
        'priority',
        'is_active',
        'start_date',
        'end_date',
        'impressions',
        'clicks',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('start_date')
                    ->orWhere('start_date', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            });
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeOfPosition($query, $position)
    {
        return $query->where('position', $position);
    }

    public function recordImpression()
    {
        $this->increment('impressions');
    }

    public function recordClick()
    {
        $this->increment('clicks');
    }
}
