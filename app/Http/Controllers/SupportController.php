<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\SupportReply;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    public function index()
    {
        $tickets = SupportTicket::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('support', compact('tickets'));
    }

    public function create()
    {
        return view('support-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|min:5',
            'message' => 'required|min:10',
        ]);

        $ticket = SupportTicket::create([
            'user_id' => Auth::id(),
            'subject' => $request->subject,
            'status' => 'open',
            'priority' => $request->priority ?? 'normal',
        ]);

        SupportReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'is_admin_reply' => false,
            'message' => $request->message,
        ]);

        return redirect()->route('support.show', $ticket->id)
            ->with('success', 'Support ticket created successfully!');
    }

    public function show($id)
    {
        $ticket = SupportTicket::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $replies = SupportReply::where('ticket_id', $ticket->id)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('support-show', compact('ticket', 'replies'));
    }

    public function reply(Request $request, $id)
    {
        $ticket = SupportTicket::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($ticket->status === 'closed') {
            return back()->with('error', 'This ticket is closed.');
        }

        $request->validate([
            'message' => 'required|min:3',
        ]);

        SupportReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'is_admin_reply' => false,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Reply sent!');
    }

    public function close($id)
    {
        $ticket = SupportTicket::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $ticket->status = 'closed';
        $ticket->save();

        return redirect()->route('support')
            ->with('success', 'Ticket closed.');
    }
}