<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodDonation extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'campaign_id',
        'title',
        'donation_type',
        'food_category',
        'quantity',
        'quantity_unit',
        'pickup_address',
        'pickup_date',
        'expiry_date',
        'status',
        'documents',
        'notes',
        'received_by_user_id',
    ];

    protected $casts = [
        'pickup_date' => 'date',
        'expiry_date' => 'date',
        'documents' => 'array',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by_user_id');
    }
}
