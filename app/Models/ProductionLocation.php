<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'address',
        'latitude',
        'longitude',
        'phone',
        'main_products',
        'visit_capacity',
        'edu_activities',
        'is_open_visit',
        'photo_url',
    ];

    protected $casts = [
        'is_open_visit' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    protected $appends = [
        'image_url',
    ];

    /**
     * Get normalized photo URL.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->photo_url) {
            return null;
        }

        if (str_starts_with($this->photo_url, 'http://') || str_starts_with($this->photo_url, 'https://')) {
            return $this->photo_url;
        }

        $cleanPath = preg_replace('#^(public/|storage/)#', '', $this->photo_url);

        return asset('storage/' . $cleanPath);
    }
}
