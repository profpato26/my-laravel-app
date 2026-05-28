<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteSettingsController extends Controller
{
    public function index()
    {
        $settings = DB::table('site_settings')->pluck('value', 'key');
        return view('admin.site-settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'whatsapp_number' => 'required',
            'logo' => 'nullable|file|image|mimes:svg,png,jpg,gif|max:2048',
            'favicon' => 'nullable|file|image|mimes:ico,png,jpg,gif|max:512',
        ]);

        $textFields = ['whatsapp_number', 'smsactivate_api_key'];

        foreach ($textFields as $key) {
            if ($request->has($key) && !empty($request->$key)) {
                DB::table('site_settings')->updateOrInsert(
                    ['key' => $key],
                    ['value' => $request->$key, 'updated_at' => now()]
                );
            }
        }

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = 'logo.' . $file->getClientOriginalExtension();
            $file->move(public_path(''), $filename);
            DB::table('site_settings')->updateOrInsert(
                ['key' => 'logo'],
                ['value' => $filename, 'updated_at' => now()]
            );
        }

        if ($request->hasFile('favicon')) {
            $file = $request->file('favicon');
            $filename = 'favicon.' . $file->getClientOriginalExtension();
            $file->move(public_path(''), $filename);
            DB::table('site_settings')->updateOrInsert(
                ['key' => 'favicon'],
                ['value' => $filename, 'updated_at' => now()]
            );
        }

        return back()->with('success', 'Settings updated successfully!');
    }
}