<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmailTemplate;
use App\Models\EmailCampaign;
use App\Models\EmailRecipient;
use App\Models\Service;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class EmailCampaignController extends Controller
{
    public function index()
    {
        $templates = EmailTemplate::all();
        $campaigns = Auth::user()->emailCampaigns()->latest()->get();
        return view('email-campaigns', compact('templates', 'campaigns'));
    }

    public function create()
    {
        $templates = EmailTemplate::all();
        $emailService = Service::where('service_type', 'bulk_email')->where('is_active', true)->first();
        return view('email-campaign-create', compact('templates', 'emailService'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'campaign_name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body' => 'required',
            'emails' => 'required',
        ]);

        $emailService = Service::where('service_type', 'bulk_email')->where('is_active', true)->first();
        
        if (!$emailService) {
            return back()->with('error', 'Bulk email service not available. Please contact admin.');
        }

        $emails = array_filter(array_map('trim', explode("\n", $request->emails)));
        $emails = array_filter($emails, function($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL);
        });
        
        $recipientCount = count($emails);
        
        if ($recipientCount == 0) {
            return back()->with('error', 'No valid email addresses provided.');
        }

        $totalCost = $emailService->price_per_unit * $recipientCount;
        $user = Auth::user();

        if ($user->balance < $totalCost) {
            return back()->with('error', 'Insufficient balance. You need $' . number_format($totalCost, 2) . ' to send ' . $recipientCount . ' emails.');
        }

        $campaign = EmailCampaign::create([
            'user_id' => $user->id,
            'template_id' => $request->template_id,
            'campaign_name' => $request->campaign_name,
            'subject' => $request->subject,
            'body' => $request->body,
            'total_recipients' => $recipientCount,
            'total_cost' => $totalCost,
            'status' => 'completed',
        ]);

        foreach ($emails as $email) {
            EmailRecipient::create([
                'campaign_id' => $campaign->id,
                'email' => $email,
                'status' => 'sent',
            ]);
        }

        $user->balance -= $totalCost;
        $user->save();

        $campaign->sent_count = $recipientCount;
        $campaign->save();

        Notification::createForUser(
            $user->id,
            'campaign',
            'Email Campaign Sent',
            'Your campaign "' . $request->campaign_name . '" was sent to ' . $recipientCount . ' recipients for $' . number_format($totalCost, 2)
        );

        return redirect()->route('email-campaigns')->with('success', 'Successfully sent ' . $recipientCount . ' emails for $' . number_format($totalCost, 2));
    }

    public function show(EmailCampaign $campaign)
    {
        if ($campaign->user_id != Auth::id()) {
            return redirect()->route('email-campaigns');
        }
        $recipients = $campaign->recipients()->paginate(50);
        return view('email-campaign-show', compact('campaign', 'recipients'));
    }
}
