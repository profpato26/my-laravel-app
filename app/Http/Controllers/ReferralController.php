<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReferralSettings;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class ReferralController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $settings = ReferralSettings::getSettings();
        $referrals = $user->referrals()->get();
        return view('referral', compact('user', 'settings', 'referrals'));
    }

    public function transferToMain(Request $request)
    {
        $user = Auth::user();
        
        if ($user->referral_earnings <= 0) {
            return back()->with('error', 'No referral earnings to transfer');
        }

        $amount = $request->input('amount', $user->referral_earnings);
        
        if ($amount <= 0 || $amount > $user->referral_earnings) {
            return back()->with('error', 'Invalid amount');
        }

        $user->balance += $amount;
        $user->referral_earnings -= $amount;
        $user->save();

        Notification::createForUser(
            $user->id,
            'transfer',
            'Referral Bonus Transferred',
            '$' . number_format($amount, 2) . ' transferred from referral earnings to main balance'
        );

        return back()->with('success', 'Transferred $' . number_format($amount, 2) . ' to main balance');
    }
}