<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', '!=', 'admin')->orderBy('created_at', 'desc')->get();
        return view('admin.users', compact('users'));
    }

    public function show(User $user)
    {
        return view('admin.user-detail', compact('user'));
    }

    public function addFunds(Request $request, User $user)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'note' => 'nullable|string|max:255',
        ]);

        $user->balance += $request->amount;
        $user->save();

        Notification::createForUser(
            $user->id,
            'deposit',
            'Funds Added',
            'Admin has added $' . number_format($request->amount, 2) . ' to your account.' . ($request->note ? ' Note: ' . $request->note : '')
        );

        return back()->with('success', 'Added $' . number_format($request->amount, 2) . ' to user balance');
    }

    public function deductFunds(Request $request, User $user)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'note' => 'nullable|string|max:255',
        ]);

        if ($user->balance < $request->amount) {
            return back()->with('error', 'Insufficient balance. User has $' . number_format($user->balance, 2));
        }

        $user->balance -= $request->amount;
        $user->save();

        Notification::createForUser(
            $user->id,
            'deduction',
            'Funds Deducted',
            'Admin has deducted $' . number_format($request->amount, 2) . ' from your account.' . ($request->note ? ' Note: ' . $request->note : '')
        );

        return back()->with('success', 'Deducted $' . number_format($request->amount, 2) . ' from user balance');
    }

    public function loginAsUser(User $user)
    {
        if (!Auth::user()->isAdmin()) {
            return back()->with('error', 'Unauthorized');
        }

        Session::put('admin_id', Auth::id());
        Auth::login($user);
        
        return redirect()->route('dashboard')->with('success', 'Logged in as ' . $user->name);
    }

    public function switchBackToAdmin()
    {
        $adminId = Session::get('admin_id');
        if ($adminId) {
            $admin = User::find($adminId);
            Auth::login($admin);
            Session::forget('admin_id');
            return redirect()->route('admin.dashboard')->with('success', 'Switched back to admin');
        }
        
        return redirect('/');
    }
}