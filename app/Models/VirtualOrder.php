<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VirtualOrder extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'country',
        'country_name',
        'platform',
        'platform_name',
        'phone_number',
        'cost_price',
        'sell_price',
        'profit',
        'status',
        'otp_code',
        'expires_at',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'sell_price' => 'decimal:2',
        'profit' => 'decimal:2',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
