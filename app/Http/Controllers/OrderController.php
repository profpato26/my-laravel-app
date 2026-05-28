<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Service;
use App\Models\Notification;
use App\Services\SocialMediaService;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()->latest()->get();
        return view('orders', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'quantity' => 'required|integer|min:1',
            'platform' => 'required|string',
            'link' => 'required|url',
        ]);

        $service = Service::findOrFail($request->service_id);
        $totalPrice = $service->price_per_unit * $request->quantity;

        $user = Auth::user();

        if ($user->balance < $totalPrice) {
            return back()->with('error', 'Insufficient balance. Please deposit funds.');
        }

        $order = new Order();
        $order->user_id = $user->id;
        $order->service_id = $service->id;
        $order->quantity = $request->quantity;
        $order->total_price = $totalPrice;
        $order->platform = $request->platform;
        $order->link = $request->link;
        $order->status = 'pending';
        $order->save();

        $user->balance -= $totalPrice;
        $user->save();

        // Process the order via SocialMediaService (real API or demo)
        SocialMediaService::processOrder($order);

        Notification::createForUser(
            $user->id,
            'order',
            'Order Placed',
            'Your order for ' . $service->service_name . ' (Qty: ' . $request->quantity . ') has been placed for $' . number_format($totalPrice, 2)
        );

        return redirect()->route('orders')->with('success', 'Order placed successfully!');
    }
}