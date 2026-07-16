<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'profile_type'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->profile_type === 'admin';
    }

    /**
     * Scope to filter admin users
     */
    public function scopeAdmins(Builder $query): Builder
    {
        return $query->where('profile_type', 'admin');
    }

    /**
     * Scope to filter editor users
     */
    public function scopeEditors(Builder $query): Builder
    {
        return $query->where('profile_type', 'editor');
    }

    /**
     * Scope to filter by profile type
     */
    public function scopeByProfileType(Builder $query, string $profileType): Builder
    {
        return $query->where('profile_type', $profileType);
    }
}
