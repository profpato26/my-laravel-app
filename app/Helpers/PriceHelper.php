<?php

namespace App\Helpers;

class PriceHelper
{
    const EXCHANGE_RATE = 1380; // 1 USD = N1,380

    public static function formatUSD($amount)
    {
        return '$' . number_format($amount, 2);
    }

    public static function formatNaira($amount)
    {
        $naira = $amount * self::EXCHANGE_RATE;
        return '₦' . number_format($naira, 2);
    }

    public static function formatDual($amount)
    {
        return self::formatUSD($amount) . ' / ' . self::formatNaira($amount);
    }

    public static function toNaira($amount)
    {
        return $amount * self::EXCHANGE_RATE;
    }

    public static function getExchangeRate()
    {
        return self::EXCHANGE_RATE;
    }
}