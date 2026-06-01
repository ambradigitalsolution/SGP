<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AffiliateController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $profile = $user->affiliateProfile;
        
        $commissions = \App\Models\Commission::where('affiliate_user_id', $user->id)->get();
        $orders = \App\Models\Order::where('affiliate_user_id', $user->id)->latest()->get();
        
        return view('affiliate.dashboard', compact('user', 'profile', 'commissions', 'orders'));
    }
}
