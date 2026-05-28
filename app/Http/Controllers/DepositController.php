<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deposit;
use App\Models\PaymentSetting;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class DepositController extends Controller
{
    public function index()
    {
        $cryptoSettings = PaymentSetting::where('payment_type', 'crypto')->where('is_active', true)->get();
        $bankSettings = PaymentSetting::where('payment_type', 'bank_transfer')->where('is_active', true)->get();
        $exchangeRate = 1380; // USD to Naira rate
        return view('deposit', compact('cryptoSettings', 'bankSettings', 'exchangeRate'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10',
            'payment_method' => 'required|in:crypto,bank_transfer',
            'transaction_proof' => 'required|file|mimes:jpg,jpeg,png,pdf',
        ]);

        $deposit = new Deposit();
        $deposit->user_id = Auth::id();
        $deposit->amount = $request->amount;
        $deposit->payment_method = $request->payment_method;
        $deposit->status = 'pending';

        if ($request->hasFile('transaction_proof')) {
            $path = $request->file('transaction_proof')->store('deposits', 'public');
            $deposit->transaction_proof = $path;
        }

        $deposit->save();

        Notification::createForUser(
            Auth::id(),
            'deposit',
            'Deposit Submitted',
            'Your deposit of $' . number_format($request->amount, 2) . ' has been submitted and is waiting for admin approval.'
        );

        return redirect()->route('dashboard')->with('success', 'Deposit submitted! Waiting for admin approval.');
    }

    public function approve($id)
    {
        $deposit = Deposit::findOrFail($id);
        $deposit->status = 'approved';
        $deposit->save();

        $user = $deposit->user;
        $user->balance += $deposit->amount;
        $user->save();

        Notification::createForUser(
            $user->id,
            'deposit',
            'Deposit Approved',
            'Your deposit of $' . number_format($deposit->amount, 2) . ' has been approved and added to your balance.'
        );

        if ($user->referred_by && $user->referrer) {
            $settings = \App\Models\ReferralSettings::getSettings();
            if ($settings->is_active && $settings->referrer_bonus > 0) {
                $referrer = $user->referrer;
                $referrer->referral_earnings += $settings->referrer_bonus;
                $referrer->referral_count += 1;
                $referrer->save();
            }
        }

        return back()->with('success', 'Deposit approved and balance credited.');
    }

    public function reject($id)
    {
        $deposit = Deposit::findOrFail($id);
        $deposit->status = 'rejected';
        $deposit->save();
        
        Notification::createForUser(
            $deposit->user_id,
            'deposit',
            'Deposit Rejected',
            'Your deposit of $' . number_format($deposit->amount, 2) . ' has been rejected. Please contact support for more information.'
        );
        
        return back()->with('success', 'Deposit rejected.');
    }
}