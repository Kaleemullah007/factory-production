<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'user_type',
        'is_factory_user',
        'picture',
        'status',
        'business_email',
        'business_name',
        'address',
        'postal_code',
        'business_phone',
        'country',
        'invoice_template',
        'per_page',
        'custom_note',
        'custom_note_heading',
        'logo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relationship to UserRole model.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * Determine if the user has a specific role.
     */
    public function hasRole(string|iterable $role): bool
    {
        foreach (collect($role) as $r) {
            if ($this->roles->contains('role', $r)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Relationship with the Activity model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function modelActivities()
    {
        return $this->morphMany(Activity::class, 'model');
    }
}
