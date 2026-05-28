<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\SupportReply;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportTicket::query();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $tickets = $query->orderBy('created_at', 'desc')
            ->paginate(20);

        $openCount = SupportTicket::where('status', 'open')->count();
        $pendingCount = SupportTicket::where('status', 'pending')->count();
        $closedCount = SupportTicket::where('status', 'closed')->count();

        return view('admin.support', compact('tickets', 'openCount', 'pendingCount', 'closedCount'));
    }

    public function show($id)
    {
        $ticket = SupportTicket::findOrFail($id);
        $replies = SupportReply::where('ticket_id', $ticket->id)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('admin.support-show', compact('ticket', 'replies'));
    }

    public function reply(Request $request, $id)
    {
        $ticket = SupportTicket::findOrFail($id);

        $request->validate([
            'message' => 'required|min:3',
        ]);

        SupportReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'is_admin_reply' => true,
            'message' => $request->message,
        ]);

        if ($ticket->status === 'open') {
            $ticket->status = 'pending';
            $ticket->save();
        }

        Notification::createForUser(
            $ticket->user_id,
            'support',
            'Support Reply',
            'Admin has replied to your ticket: ' . $ticket->subject
        );

        return back()->with('success', 'Reply sent to customer!');
    }

    public function close($id)
    {
        $ticket = SupportTicket::findOrFail($id);
        $ticket->status = 'closed';
        $ticket->save();

        Notification::createForUser(
            $ticket->user_id,
            'support',
            'Ticket Closed',
            'Your support ticket has been closed: ' . $ticket->subject
        );

        return back()->with('success', 'Ticket closed.');
    }

    public function open($id)
    {
        $ticket = SupportTicket::findOrFail($id);
        $ticket->status = 'open';
        $ticket->save();

        return back()->with('success', 'Ticket reopened.');
    }
}