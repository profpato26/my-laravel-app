<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;

class ReferralController extends Controller
{
    public function index()
    {
        $referrals = User::whereNotNull('referred_by')
            ->with('referrer')
            ->latest()
            ->get();
        
        $referrers = User::where('referral_count', '>', 0)
            ->orderByDesc('referral_count')
            ->get();
        
        $totalEarnings = User::sum('referral_earnings');
        
        return view('admin.referrals', compact('referrals', 'referrers', 'totalEarnings'));
    }
}