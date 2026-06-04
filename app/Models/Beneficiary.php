<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Beneficiary extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'category',
        'gender',
        'age_group',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'pincode',
        'needs',
        'family_size',
        'status',
        'notes',
    ];

    protected $casts = [
        'family_size' => 'integer',
    ];

    public function foodDistributions(): HasMany
    {
        return $this->hasMany(FoodDistribution::class);
    }
}
