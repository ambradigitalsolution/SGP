<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use Illuminate\Support\Facades\Cookie;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        // If there's a ref code in URL, save it to a cookie for 30 days (43200 minutes)
        if ($request->has('ref')) {
            Cookie::queue('affiliate_ref', $request->query('ref'), 43200);
        }

        $products = Product::all();

        return view('landing', compact('products'));
    }
}
