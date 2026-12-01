<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'location',
        'status',
        'summary',
        'description',
        'featured_image',
        'gallery',
        'specifications',
        'client',
        'sort_order',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'gallery' => 'array',
        'specifications' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Proje görseli yolunu (tracked public/images veya public/storage) tam URL'ye çözer.
     */
    public function resolveImageUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $trimmed = ltrim($path, '/');

        if (str_starts_with($trimmed, 'images/') || str_starts_with($trimmed, 'storage/')) {
            return asset($trimmed);
        }

        return asset('storage/'.$trimmed);
    }

    /**
     * Ana kapak görseli URL'si.
     */
    public function getFeaturedImageUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->featured_image);
    }

    /**
     * Lokasyon alanında alan adı tanımlıysa canlı URL döner.
     */
    public function getLiveUrlAttribute(): ?string
    {
        $location = trim((string) $this->location);
        if (empty($location)) {
            return null;
        }

        if (str_starts_with($location, 'http://') || str_starts_with($location, 'https://')) {
            return $location;
        }

        if (preg_match('/^([a-z0-9-]+\.)+[a-z]{2,}(\/\S*)?$/i', $location)) {
            return 'https://'.$location;
        }

        return null;
    }
}
