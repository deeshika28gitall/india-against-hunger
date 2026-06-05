<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OriginPressLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'origin_press_section_id',
        'label',
        'url',
        'icon_class',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(OriginPressSection::class, 'origin_press_section_id');
    }
}
