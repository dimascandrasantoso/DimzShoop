<?php

namespace App\Http\Controllers\Api;

use App\Models\JokiOrder;
use App\Models\TopupOrder;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function show($invoice_id)
    {
        if (str_starts_with($invoice_id, 'INV-JK-')) {
            $order = JokiOrder::with('user')
                ->where('invoice_id', $invoice_id)
                ->where('user_id', Auth::id())
                ->firstOrFail();
            $order->type = 'joki';
        } elseif (str_starts_with($invoice_id, 'INV-TP-')) {
            $order = TopupOrder::with('user', 'items.product')
                ->where('invoice_id', $invoice_id)
                ->where('user_id', Auth::id())
                ->firstOrFail();
            $order->type = 'topup';
        } else {
            return $this->error('Format nomor invoice tidak dikenal', 404);
        }

        return $this->success($order, 'Detail pembayaran');
    }
}
