<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donor extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'organization_name',
        'donor_type',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'pincode',
        'contact_person',
        'status',
        'notes',
    ];

    public function foodDonations(): HasMany
    {
        return $this->hasMany(FoodDonation::class);
    }
}
