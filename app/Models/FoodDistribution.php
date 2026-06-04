<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodDistribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'beneficiary_id',
        'conducted_by_user_id',
        'distribution_date',
        'location',
        'distribution_type',
        'total_beneficiaries',
        'total_meals',
        'food_items',
        'documents',
        'status',
        'notes',
    ];

    protected $casts = [
        'distribution_date' => 'datetime',
        'food_items' => 'array',
        'documents' => 'array',
        'total_beneficiaries' => 'integer',
        'total_meals' => 'integer',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function conductor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'conducted_by_user_id');
    }
}
