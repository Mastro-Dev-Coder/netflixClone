<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'subscription_id',
        'subscription_start',
        'subscription_end',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'subscription_start' => 'datetime',
            'subscription_end' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function hasActiveSubscription(): bool
    {
        if (!$this->subscription_id || !$this->subscription_end) {
            return false;
        }
        
        return $this->subscription_end->isFuture();
    }
}
