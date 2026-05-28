<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReferralSettings;

class ReferralSettingsController extends Controller
{
    public function index()
    {
        $settings = ReferralSettings::first() ?? ReferralSettings::create([
            'bonus_percentage' => 10,
            'referrer_bonus' => 5,
            'referee_bonus' => 5,
            'is_active' => true,
        ]);
        return view('admin.referral-settings', compact('settings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bonus_percentage' => 'required|numeric|min:0|max:100',
            'referrer_bonus' => 'required|numeric|min:0',
            'referee_bonus' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $settings = ReferralSettings::first();
        if ($settings) {
            $settings->update($request->all());
        } else {
            ReferralSettings::create($request->all());
        }

        return back()->with('success', 'Referral settings updated!');
    }
}