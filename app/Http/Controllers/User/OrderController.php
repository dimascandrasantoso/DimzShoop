<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\JokiOrder;
use App\Models\TopupOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $jokiOrders = JokiOrder::with('user')
            ->where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'invoice_id' => $order->invoice_id,
                    'category' => 'Jasa Joki',
                    'product_detail' => $order->from_rank . ' -> ' . $order->to_rank,
                    'total_price' => $order->total_price,
                    'payment_proof' => $order->payment_proof,
                    'status' => $order->status,
                    'confirmed_at' => $order->confirmed_at,
                    'created_at' => $order->created_at,
                    'type' => 'joki',
                    'order' => $order,
                ];
            });

        $topupOrders = TopupOrder::with('user', 'items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(function ($order) {
                $productNames = $order->items->map(function ($item) {
                    return $item->product_display_name;
                })->implode(', ');

                return [
                    'id' => $order->id,
                    'invoice_id' => $order->invoice_id,
                    'category' => 'Topup Diamond',
                    'product_detail' => $productNames ?: $order->user_id_game,
                    'total_price' => $order->total_price,
                    'payment_proof' => $order->payment_proof,
                    'status' => $order->status,
                    'confirmed_at' => $order->confirmed_at,
                    'created_at' => $order->created_at,
                    'type' => 'topup',
                    'order' => $order,
                ];
            });

        $orders = $jokiOrders->concat($topupOrders)->sortByDesc('created_at');

        return view('user.orders.index', compact('orders'));
    }

    public function uploadProof(Request $request, $type, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($type === 'joki') {
            $order = JokiOrder::where('user_id', Auth::id())->findOrFail($id);
        } else {
            $order = TopupOrder::where('user_id', Auth::id())->findOrFail($id);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');
        $order->update([
            'payment_proof' => $path,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diupload. Menunggu konfirmasi admin.');
    }

    public function receipt($type, $id)
    {
        if ($type === 'joki') {
            $order = JokiOrder::with('user')
                ->where('user_id', Auth::id())
                ->whereIn('status', ['completed', 'failed'])
                ->findOrFail($id);
        } else {
            $order = TopupOrder::with('user', 'items.product')
                ->where('user_id', Auth::id())
                ->whereIn('status', ['completed', 'failed'])
                ->findOrFail($id);
        }

        return view('user.orders.receipt', compact('order', 'type'));
    }
}
