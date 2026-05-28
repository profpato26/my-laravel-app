<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VirtualOrder;
use App\Models\Notification;
use App\Services\VirtualNumberService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VirtualNumberController extends Controller
{
    protected $virtualService;

    public function __construct()
    {
        $this->virtualService = new VirtualNumberService();
    }

    public function index()
    {
        $orders = VirtualOrder::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('virtual-numbers', compact('orders'));
    }

    public function getCountries()
    {
        $countries = $this->virtualService->getCountries();
        return response()->json($countries);
    }

    public function getPlatforms()
    {
        $services = $this->virtualService->getServices();
        return response()->json($services);
    }

    public function getPlatformsByCountry(Request $request)
    {
        $countryCode = $request->country_id ?: 'US';
        $services = $this->virtualService->getServicesByCountry($countryCode);
        return response()->json($services);
    }

    public function getPrice(Request $request)
    {
        $request->validate([
            'country' => 'required',
            'app' => 'required'
        ]);

        $priceInfo = $this->virtualService->getPrice($request->country, $request->app);
        
        if ($priceInfo) {
            return response()->json([
                'cost' => $priceInfo['cost'],
                'markup' => $priceInfo['markup'],
                'sell_price' => $priceInfo['sell_price'],
                'count' => $priceInfo['count']
            ]);
        }
        
        return response()->json(['error' => 'Price not available'], 404);
    }

    public function order(Request $request)
    {
        $request->validate([
            'country' => 'required',
            'app' => 'required',
            'country_name' => 'required',
            'app_name' => 'required',
        ]);

        $user = Auth::user();

        $priceInfo = $this->virtualService->getPrice($request->country, $request->app);
        
        if (!$priceInfo) {
            return back()->with('error', 'Cannot get price. Please try again.');
        }

        $totalCost = $priceInfo['sell_price'];

        if ($user->balance < $totalCost) {
            return back()->with('error', 'Insufficient balance. Please deposit funds.');
        }

        $orderResult = $this->virtualService->orderNumber($request->country, $request->app);

        if (!isset($orderResult['response']) || !isset($orderResult['response']['activation_id'])) {
            $error = $orderResult['response']['message'] ?? 'No numbers available';
            return back()->with('error', $error);
        }

        $activation = $orderResult['response'];

        DB::beginTransaction();
        try {
            $virtualOrder = VirtualOrder::create([
                'user_id' => $user->id,
                'order_id' => $activation['activation_id'],
                'country' => $request->country,
                'country_name' => $request->country_name,
                'platform' => $request->app,
                'platform_name' => $request->app_name,
                'phone_number' => $activation['phone'] ?? '',
                'cost_price' => $priceInfo['cost'],
                'sell_price' => $totalCost,
                'profit' => $priceInfo['markup'],
                'status' => 'active',
                'expires_at' => now()->addMinutes(20),
            ]);

            $user->balance -= $totalCost;
            $user->save();

            DB::commit();

            return redirect()->route('virtual.show', $virtualOrder->id)
                ->with('success', 'Number ordered! Use: ' . ($activation['phone'] ?? 'N/A'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $order = VirtualOrder::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('virtual-number-show', compact('order'));
    }

    public function checkOtp(Request $request, $id)
    {
        $order = VirtualOrder::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $otpResult = $this->virtualService->getOtp($order->order_id);

        if ($otpResult) {
            $order->otp_code = $otpResult;
            $order->save();

            Notification::createForUser(
                Auth::id(),
                'virtual',
                'OTP Received',
                'Your verification code is: ' . $otpResult
            );

            return response()->json([
                'success' => true,
                'otp' => $otpResult
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No OTP received yet. Click "Check OTP" again after sending the verification code.'
        ]);
    }

    public function cancel($id)
    {
        $order = VirtualOrder::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->status !== 'active') {
            return back()->with('error', 'Cannot cancel this order');
        }

        $this->virtualService->cancelOrder($order->order_id);

        $refund = $order->sell_price;
        $user = $order->user;
        $user->balance += $refund;
        $user->save();

        $order->status = 'cancelled';
        $order->save();

        return redirect()->route('virtual-numbers')
            ->with('success', 'Order cancelled. $' . number_format($refund, 2) . ' refunded.');
    }

    public function complete($id)
    {
        $order = VirtualOrder::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $this->virtualService->finishOrder($order->order_id);

        $order->status = 'completed';
        $order->save();

        Notification::createForUser(
            Auth::id(),
            'virtual',
            'Verification Complete',
            'Your virtual number verification is complete!'
        );

        return redirect()->route('virtual-numbers')
            ->with('success', 'Verification marked as complete!');
    }
}