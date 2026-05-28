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
        'role',
        'balance',
        'referral_code',
        'referred_by',
        'referral_earnings',
        'referral_count',
        'failed_attempts',
        'locked_until',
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
            'balance' => 'decimal:2',
            'referral_earnings' => 'decimal:2',
            'locked_until' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($user) {
            if (empty($user->referral_code)) {
                $user->referral_code = $user->generateReferralCode();
            }
            if (is_null($user->failed_attempts)) {
                $user->failed_attempts = 0;
            }
        });
    }

    public function generateReferralCode()
    {
        return strtoupper(substr($this->name, 0, 3)) . rand(1000, 9999);
    }

    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function deposits()
    {
        return $this->hasMany(Deposit::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function emailCampaigns()
    {
        return $this->hasMany(EmailCampaign::class);
    }

    public function whatsAppCampaigns()
    {
        return $this->hasMany(WhatsAppCampaign::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class)->latest();
    }

    public function unreadNotifications()
    {
        return $this->hasMany(Notification::class)->where('is_read', false);
    }

    public function isLocked()
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    public function incrementFailedAttempts()
    {
        $this->increment('failed_attempts');
    }

    public function lockAccount()
    {
        $this->update([
            'locked_until' => now()->addMinutes(30),
        ]);
    }

    public function unlockAccount()
    {
        $this->update([
            'failed_attempts' => 0,
            'locked_until' => null,
        ]);
    }

    public function resetFailedAttempts()
    {
        $this->update([
            'failed_attempts' => 0,
            'locked_until' => null,
        ]);
    }
}