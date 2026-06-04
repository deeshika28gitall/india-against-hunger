<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'start_date',
        'end_date',
        'goal_amount',
        'collected_amount',
        'status',
        'banner_path',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'goal_amount' => 'decimal:2',
        'collected_amount' => 'decimal:2',
    ];

    public function foodDonations(): HasMany
    {
        return $this->hasMany(FoodDonation::class);
    }

    public function foodDistributions(): HasMany
    {
        return $this->hasMany(FoodDistribution::class);
    }

    public function volunteers(): BelongsToMany
    {
        return $this->belongsToMany(Volunteer::class, 'campaign_volunteers')
            ->using(CampaignVolunteer::class)
            ->withPivot(['assigned_role', 'assignment_status', 'notes'])
            ->withTimestamps();
    }
}
