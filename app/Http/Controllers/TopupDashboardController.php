<?php

namespace App\Http\Controllers;

use App\Models\TopupOrder;
use App\Models\TopupOrderItem;
use App\Models\Product;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TopupDashboardController extends Controller
{
    public function index()
    {
        $products = Product::where('category', 'Topup Diamond')->where('status', 'active')->get();

        return view('dashboard.topup', compact('products'));
    }

    /**
     * Menyimpan pesanan Top Up
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk melanjutkan pemesanan.');
        }

        $request->validate([
            'user_id'         => 'required',
            'zone_id'         => 'required',
            'checkout_items'  => 'required',
            'payment_method'  => 'required'
        ]);

        $items = json_decode($request->checkout_items, true);

        if (!$items || count($items) < 1) {
            return back()->withErrors([
                'message' => 'Silakan pilih minimal 1 paket diamond.'
            ]);
        }

        $invoice = 'INV-TP-' . strtoupper(Str::random(8));

        $totalPrice = 0;
        $validItems = [];

        foreach ($items as $item) {
            if (!isset($item['id'])) {
                return back()->withErrors([
                    'message' => 'ID produk tidak ditemukan.'
                ]);
            }

            $product = Product::find($item['id']);

            if (!$product) {
                return back()->withErrors([
                    'message' => 'Produk dengan ID ' . $item['id'] . ' tidak ditemukan.'
                ]);
            }

            $qty = $item['qty'] ?? 1;
            $totalPrice += ($product->price * $qty);

            $validItems[] = [
                'product' => $product,
                'qty'     => $qty,
            ];
        }

        $order = TopupOrder::create([
            'invoice_id'     => $invoice,
            'user_id'        => Auth::id(),
            'user_id_game'   => $request->user_id,
            'zone_id_game'   => $request->zone_id,
            'total_price'    => $totalPrice,
            'payment_method' => $request->payment_method,
            'status'         => 'pending'
        ]);

        foreach ($validItems as $item) {
            TopupOrderItem::create([
                'topup_order_id'   => $order->id,
                'product_id'       => $item['product']->id,
                'quantity'         => $item['qty'],
                'price_snapshot'   => $item['product']->price,
            ]);
        }

        // Notifikasi admin
        User::where('role', 'admin')->get()->each->notify(
            new NewOrderNotification('topup', $invoice, Auth::user()->name, $totalPrice)
        );

        return redirect()->route('payment.show', ['invoice_id' => $invoice]);
    }
}
