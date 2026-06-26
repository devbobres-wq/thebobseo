<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Contracts\Auth\MustVerifyEmail; // <-- add

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, Notifiable, SoftDeletes;

    protected $casts = [
        'is_owner' => 'bool',
        'is_active' => 'bool',
        'suspended_until' => 'datetime',
        'email_verified_at' => 'datetime',
    ];

    protected $fillable = ['name','email','password','role','plan'];
    protected $hidden = ['password','remember_token'];


    public function flows(): HasMany { return $this->hasMany(Flow::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }

    public function isAdmin(): bool { return $this->role === 'admin'; }


    // app/Models/User.php
    public function subscription()
    {
        return $this->hasOne(\App\Models\Subscription::class);
    }


    public function getIsOwnerAttribute(): bool
    {
        return (bool) ($this->attributes['is_owner'] ?? false);
    }

}
