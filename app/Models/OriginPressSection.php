<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OriginPressSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_badge',
        'section_heading',
        'short_description',
        'story_title',
        'story_details',
        'image_path',
        'external_link_label',
        'external_link_url',
        'sort_order',
        'is_active',
        'is_featured',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public static function resolveMediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $storedPath = ltrim($path, '/');

        if (Storage::disk('public')->exists($storedPath)) {
            $url = Storage::disk('public')->url($storedPath);

            return parse_url($url, PHP_URL_PATH) ?: $url;
        }

        if (Str::startsWith($storedPath, 'images/')) {
            return asset($storedPath);
        }

        return null;
    }

    public function links(): HasMany
    {
        return $this->hasMany(OriginPressLink::class, 'origin_press_section_id');
    }
}
