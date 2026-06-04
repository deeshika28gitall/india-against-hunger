<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'avatar_path',
        'status',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected function role(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->normalizeRole($value),
            set: fn ($value) => $this->normalizeRole($value),
        );
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public static function normalizeRole(?string $value): string
    {
        return 'admin';
    }

    public function volunteerProfile(): HasOne
    {
        return $this->hasOne(Volunteer::class);
    }

    public function donorProfile(): HasOne
    {
        return $this->hasOne(Donor::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function managedFoodDonations(): HasMany
    {
        return $this->hasMany(FoodDonation::class, 'received_by_user_id');
    }

    public function managedFoodDistributions(): HasMany
    {
        return $this->hasMany(FoodDistribution::class, 'conducted_by_user_id');
    }

    public function handledEnquiries(): HasMany
    {
        return $this->hasMany(ContactEnquiry::class, 'handled_by_user_id');
    }

    public function uploadedGalleryItems(): HasMany
    {
        return $this->hasMany(Gallery::class, 'uploaded_by_user_id');
    }
}
