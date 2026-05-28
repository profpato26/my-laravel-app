<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingDeposits = \App\Models\Deposit::where('status', 'pending')->count();
        $totalUsers = \App\Models\User::where('role', 'user')->count();
        $totalOrders = \App\Models\Order::count();
        $totalRevenue = \App\Models\Order::where('status', 'completed')->sum('total_price');
        
        // Visitor Statistics
        $visitorsToday = Visitor::getDaily_stats(1);
        $visitorsWeekly = Visitor::getDaily_stats(7);
        $visitorsMonthly = Visitor::getDaily_stats(30);
        $uniqueToday = Visitor::getDaily_unique();
        $uniqueWeekly = Visitor::getWeekly_unique();
        $uniqueMonthly = Visitor::getMonthly_unique();
        $dailyStats = Visitor::getDaily_stats_by_day(7);
        
        // Referral Statistics
        $totalReferrals = User::whereNotNull('referred_by')->count();
        $activeReferrers = User::where('referral_count', '>', 0)->count();
        $totalReferralEarnings = User::sum('referral_earnings');
        $topReferrer = User::where('referral_count', '>', 0)->orderByDesc('referral_count')->first();
        
        return view('admin.dashboard', compact(
            'pendingDeposits', 
            'totalUsers', 
            'totalOrders', 
            'totalRevenue',
            'visitorsToday',
            'visitorsWeekly',
            'visitorsMonthly',
            'uniqueToday',
            'uniqueWeekly',
            'uniqueMonthly',
            'dailyStats',
            'totalReferrals',
            'activeReferrers',
            'totalReferralEarnings',
            'topReferrer'
        ));
    }
}