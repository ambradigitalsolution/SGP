<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Commission;
use App\Models\AffiliateProfile;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:50',
            'customer_address' => 'required|string',
            'product_name' => 'required|string|max:255',
            'qty' => 'required|integer|min:1',
            'total_price' => 'required|integer|min:0',
            'affiliate_ref' => 'nullable|string'
        ]);

        $affiliateUserId = null;
        $commissionAmount = 0;

        // Check for affiliate ref
        if ($request->filled('affiliate_ref')) {
            $profile = AffiliateProfile::where('affiliate_code', $request->affiliate_ref)->first();
            if ($profile) {
                $affiliateUserId = $profile->user_id;
                // Calculate 10% commission
                $commissionAmount = intval($request->total_price * 0.1);
            }
        }

        $orderId = 'ORD-' . rand(100000, 999999);

        $order = new Order();
        $order->id = $orderId;
        $order->customer_name = $request->customer_name;
        $order->customer_phone = $request->customer_phone;
        $order->customer_address = $request->customer_address;
        $order->product_name = $request->product_name;
        $order->qty = $request->qty;
        $order->total_price = $request->total_price;
        $order->affiliate_user_id = $affiliateUserId;
        $order->status = 'pending';
        $order->save();

        if ($affiliateUserId && $commissionAmount > 0) {
            $commission = new Commission();
            $commission->order_id = $order->id;
            $commission->affiliate_user_id = $affiliateUserId;
            $commission->commission_amount = $commissionAmount;
            $commission->status = 'pending';
            $commission->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat.',
            'order_id' => $order->id
        ]);
    }
}
