<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\Notification;

class DepositController extends Controller
{
    public function index()
    {
        $deposits = Deposit::with('user')->latest()->get();
        return view('admin.deposits', compact('deposits'));
    }

    public function approve(Deposit $deposit)
    {
        $deposit->status = 'approved';
        $deposit->save();

        $user = $deposit->user;
        $user->balance += $deposit->amount;
        $user->save();

        Notification::createForUser(
            $user->id,
            'deposit_approved',
            'Deposit Approved! 💰',
            'Your deposit of $' . number_format($deposit->amount, 2) . ' has been approved and your wallet has been credited. You can now use these funds to purchase any of our services.'
        );

        return back()->with('success', 'Deposit approved and balance credited!');
    }

    public function reject(Deposit $deposit)
    {
        $deposit->status = 'rejected';
        $deposit->save();

        $user = $deposit->user;
        
        Notification::createForUser(
            $user->id,
            'deposit_rejected',
            'Deposit Rejected',
            'Your deposit of $' . number_format($deposit->amount, 2) . ' has been rejected. Please contact support for more information.'
        );

        return back()->with('success', 'Deposit rejected!');
    }
}