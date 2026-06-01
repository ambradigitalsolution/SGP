<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\Withdraw;
use App\Models\User;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $orders = Order::orderBy('created_at', 'desc')->get();
        $withdraws = Withdraw::orderBy('created_at', 'desc')->get();
        
        $affiliates = User::role('mitra')->with('affiliateProfile')->get()->map(function($user) {
            $salesCount = Order::where('affiliate_user_id', $user->id)->count();
            // Commission: 10% of total sales price where order was linked to this affiliate
            $totalComm = Order::where('affiliate_user_id', $user->id)->sum('total_price') * 0.10;
            return [
                'code' => $user->affiliateProfile->ref_code ?? strtoupper(substr($user->name, 0, 5)) . '001',
                'name' => $user->name,
                'email' => $user->email,
                'sales' => $salesCount,
                'commission' => $totalComm
            ];
        });

        return view('admin.dashboard', compact('products', 'orders', 'withdraws', 'affiliates'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'pack' => 'nullable|string',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . rand(100, 999),
            'description' => 'Buku tulis berkualitas tinggi dari Sahabat Garis Pintar.',
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => '/images/BUKU1_clean.png',
        ]);

        return response()->json([
            'success' => true,
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'stock' => $product->stock,
                'packInfo' => $request->pack ?? 'Isi 10 Buku'
            ]
        ]);
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'pack' => 'nullable|string',
        ]);

        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return response()->json([
            'success' => true,
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'stock' => $product->stock,
                'packInfo' => $request->pack ?? 'Isi 10 Buku'
            ]
        ]);
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'success' => true
        ]);
    }
}
