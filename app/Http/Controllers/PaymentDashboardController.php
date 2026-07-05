<?php

namespace App\Http\Controllers;

use App\Models\JokiOrder;
use App\Models\TopupOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentDashboardController extends Controller
{
    public function show($invoice_id)
    {
        $type = '';
        $order = null;

        if (str_starts_with($invoice_id, 'INV-JK-')) {
            $type = 'joki';
            $order = JokiOrder::with('user')
                ->where('invoice_id', $invoice_id)
                ->where('user_id', Auth::id())
                ->firstOrFail();
        } elseif (str_starts_with($invoice_id, 'INV-TP-')) {
            $type = 'topup';
            $order = TopupOrder::with('user', 'items.product')
                ->where('invoice_id', $invoice_id)
                ->where('user_id', Auth::id())
                ->firstOrFail();
        } else {
            abort(404, 'Format Nomor Invoice Tidak Dikenali.');
        }

        return view('dashboard.payment', compact('order', 'type', 'invoice_id'));
    }

    public function uploadProof(Request $request, $invoice_id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if (str_starts_with($invoice_id, 'INV-JK-')) {
            $order = JokiOrder::where('invoice_id', $invoice_id)
                ->where('user_id', Auth::id())
                ->firstOrFail();
        } elseif (str_starts_with($invoice_id, 'INV-TP-')) {
            $order = TopupOrder::where('invoice_id', $invoice_id)
                ->where('user_id', Auth::id())
                ->firstOrFail();
        } else {
            abort(404);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');
        $order->update([
            'payment_proof' => $path,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diupload, menunggu konfirmasi admin.');
    }
}
