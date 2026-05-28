<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSetting extends Model
{
    protected $fillable = [
        'payment_type',
        'bank_name',
        'account_number',
        'account_name',
        'bank_instructions',
        'crypto_type',
        'wallet_address',
        'network',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
