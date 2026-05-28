<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WhatsAppCampaign;
use App\Models\WhatsAppRecipient;
use App\Models\Service;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class WhatsAppCampaignController extends Controller
{
    public function index()
    {
        $campaigns = Auth::user()->whatsAppCampaigns()->latest()->get();
        return view('whatsapp-campaigns', compact('campaigns'));
    }

    public function create()
    {
        $whatsappService = Service::where('service_type', 'whatsapp')->where('is_active', true)->first();
        return view('whatsapp-campaign-create', compact('whatsappService'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'campaign_name' => 'required|string|max:255',
            'message' => 'required',
            'phone_numbers' => 'required',
        ]);

        $whatsappService = Service::where('service_type', 'whatsapp')->where('is_active', true)->first();
        
        if (!$whatsappService) {
            return back()->with('error', 'WhatsApp service not available. Please contact admin.');
        }

        $numbers = array_filter(array_map('trim', explode("\n", $request->phone_numbers)));
        $numbers = array_filter($numbers, function($num) {
            return preg_match('/^\+?[1-9]\d{9,14}$/', str_replace(' ', '', $num));
        });
        
        $recipientCount = count($numbers);
        
        if ($recipientCount == 0) {
            return back()->with('error', 'No valid phone numbers provided.');
        }

        $totalCost = $whatsappService->price_per_unit * $recipientCount;
        $user = Auth::user();

        if ($user->balance < $totalCost) {
            return back()->with('error', 'Insufficient balance. You need $' . number_format($totalCost, 2) . ' to send to ' . $recipientCount . ' numbers.');
        }

        $campaign = WhatsAppCampaign::create([
            'user_id' => $user->id,
            'campaign_name' => $request->campaign_name,
            'message' => $request->message,
            'total_recipients' => $recipientCount,
            'total_cost' => $totalCost,
            'sent_count' => $recipientCount,
            'status' => 'completed',
        ]);

        foreach ($numbers as $number) {
            WhatsAppRecipient::create([
                'campaign_id' => $campaign->id,
                'phone_number' => $number,
                'status' => 'sent',
            ]);
        }

        $user->balance -= $totalCost;
        $user->save();

        Notification::createForUser(
            $user->id,
            'whatsapp',
            'WhatsApp Campaign Sent',
            'Your campaign "' . $request->campaign_name . '" was sent to ' . $recipientCount . ' numbers for $' . number_format($totalCost, 2)
        );

        return redirect()->route('whatsapp-campaigns')->with('success', 'Successfully sent to ' . $recipientCount . ' numbers for $' . number_format($totalCost, 2));
    }

    public function show(WhatsAppCampaign $campaign)
    {
        if ($campaign->user_id != Auth::id()) {
            return redirect()->route('whatsapp-campaigns');
        }
        $recipients = $campaign->recipients()->paginate(50);
        return view('whatsapp-campaign-show', compact('campaign', 'recipients'));
    }
}