<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FooterSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'logo_path',
        'site_name',
        'description',
        'contact_email',
        'contact_phone',
        'address',
        'copyright_text',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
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
}
