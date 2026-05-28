<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $fillable = [
        'ip_address',
        'user_agent',
        'page',
        'visited_at',
    ];

    protected $casts = [
        'visited_at' => 'datetime',
    ];

    public static function recordVisit($page = '/')
    {
        Visitor::create([
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'page' => $page,
            'visited_at' => now(),
        ]);
    }

    public static function getDaily_stats($days = 1)
    {
        return Visitor::where('visited_at', '>=', now()->subDays($days))->count();
    }

    public static function getDaily_unique()
    {
        return Visitor::where('visited_at', '>=', now()->subDay())
            ->distinct('ip_address')
            ->count('ip_address');
    }

    public static function getWeekly_unique()
    {
        return Visitor::where('visited_at', '>=', now()->subWeek())
            ->distinct('ip_address')
            ->count('ip_address');
    }

    public static function getMonthly_unique()
    {
        return Visitor::where('visited_at', '>=', now()->subMonth())
            ->distinct('ip_address')
            ->count('ip_address');
    }

    public static function getDaily_stats_by_day($days = 7)
    {
        return Visitor::selectRaw('DATE(visited_at) as date, COUNT(*) as count')
            ->where('visited_at', '>=', now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
}