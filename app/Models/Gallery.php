<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Gallery extends Model
{
    use HasFactory;

    protected $table = 'gallery';

    protected $fillable = [
        'title',
        'media_type',
        'file_path',
        'caption',
        'sort_order',
        'is_featured',
        'uploaded_by_user_id',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_featured' => 'boolean',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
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
