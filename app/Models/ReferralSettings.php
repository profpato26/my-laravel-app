<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralSettings extends Model
{
    protected $fillable = [
        'bonus_percentage',
        'referrer_bonus',
        'referee_bonus',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'bonus_percentage' => 'decimal:2',
            'referrer_bonus' => 'decimal:2',
            'referee_bonus' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public static function getSettings()
    {
        $settings = self::first();
        if (!$settings) {
            $settings = self::create([
                'bonus_percentage' => 10,
                'referrer_bonus' => 5,
                'referee_bonus' => 5,
                'is_active' => true,
            ]);
        }
        return $settings;
    }
}