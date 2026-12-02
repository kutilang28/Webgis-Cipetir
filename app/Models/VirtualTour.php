<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VirtualTour extends Model
{
    use HasFactory;

    protected $table = 'virtual_tour';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'tour_url',
        'thumbnail',
        'embed_type',
        'embed_code',
        'sanitized_code',
        'is_active',
        'sort_order',
        'version_history',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'version_history' => 'array',
    ];

    protected $appends = [
        'thumbnail_url',
        'effective_tour_url',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope for active tours.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered tours.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    /**
     * Get thumbnail URL.
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        if (!$this->thumbnail) {
            return null;
        }

        if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
            return $this->thumbnail;
        }

        $cleanPath = preg_replace('#^(public/|storage/)#', '', $this->thumbnail);

        return asset('storage/' . $cleanPath);
    }

    /**
     * Get effective tour URL (from tour_url or parsed from embed_code).
     */
    public function getEffectiveTourUrlAttribute(): string
    {
        if (!empty($this->tour_url)) {
            return $this->tour_url;
        }

        if (!empty($this->embed_code) && preg_match('/src=["\']([^"\']+)["\']/', $this->embed_code, $matches)) {
            return $matches[1];
        }

        return '/vt360/cipetir/index.html';
    }

    /**
     * Add a version to version history (keep max 5 versions).
     */
    public function addVersionHistory(string $code, ?int $userId): void
    {
        $history = $this->version_history ?? [];
        
        $newVersion = [
            'version' => count($history) + 1,
            'code_hash' => md5($code),
            'embed_code' => $code,
            'updated_by' => $userId,
            'updated_at' => now()->toDateTimeString(),
        ];

        array_unshift($history, $newVersion);
        
        // Keep only top 5
        $this->version_history = array_slice($history, 0, 5);
    }
}
