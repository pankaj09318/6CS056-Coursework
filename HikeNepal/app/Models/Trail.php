<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trail extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'location',
        'description',
        'difficulty',
        'duration_hours',
        'distance_km',
        'elevation_m',
        'latitude',
        'longitude',
        'best_season',
        'image_path',
        'status',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function trailReports(): HasMany
    {
        return $this->hasMany(TrailReport::class);
    }

    public function favourites(): HasMany
    {
        return $this->hasMany(Favourite::class);
    }
}
