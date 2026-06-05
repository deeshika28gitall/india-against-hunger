<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HeroSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'badge_text',
        'heading',
        'highlight_word_1',
        'highlight_word_2',
        'description',
        'support_line',
        'image_path',
        'show_badge',
        'show_description',
        'show_stats',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'show_badge' => 'boolean',
        'show_description' => 'boolean',
        'show_stats' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function statistics(): HasMany
    {
        return $this->hasMany(HeroStatistic::class)->orderBy('sort_order')->orderBy('id');
    }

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
}
