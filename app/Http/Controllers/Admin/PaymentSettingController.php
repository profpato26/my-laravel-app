<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;

class PaymentSettingController extends Controller
{
    public function index()
    {
        $cryptoSettings = PaymentSetting::where('payment_type', 'crypto')->get();
        $bankSettings = PaymentSetting::where('payment_type', 'bank_transfer')->get();
        return view('admin.payment-settings', compact('cryptoSettings', 'bankSettings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_type' => 'required|in:crypto,bank_transfer',
        ]);

        if ($request->payment_type === 'crypto') {
            $request->validate([
                'crypto_type' => 'required',
                'wallet_address' => 'required',
                'network' => 'required',
            ]);

            PaymentSetting::create([
                'payment_type' => 'crypto',
                'crypto_type' => $request->crypto_type,
                'wallet_address' => $request->wallet_address,
                'network' => $request->network,
                'is_active' => true,
            ]);

            return back()->with('success', 'Wallet added successfully!');
        } else {
            $request->validate([
                'bank_name' => 'required',
                'account_number' => 'required',
                'account_name' => 'required',
            ]);

            PaymentSetting::create([
                'payment_type' => 'bank_transfer',
                'bank_name' => $request->bank_name,
                'account_number' => $request->account_number,
                'account_name' => $request->account_name,
                'bank_instructions' => $request->bank_instructions,
                'is_active' => true,
            ]);

            return back()->with('success', 'Bank account added successfully!');
        }
    }

    public function update(Request $request, PaymentSetting $paymentSetting)
    {
        $request->validate([
            'is_active' => 'boolean',
        ]);

        $paymentSetting->update($request->all());
        return back()->with('success', 'Payment setting updated!');
    }

    public function destroy(PaymentSetting $paymentSetting)
    {
        $paymentSetting->delete();
        return back()->with('success', 'Payment setting deleted!');
    }
}