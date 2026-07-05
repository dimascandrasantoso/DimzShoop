<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Controller;
use App\Models\JokiOrder;
use App\Models\TopupOrder;
use App\Http\Requests\Api\UpdateStatusRequest;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('search');
        $status = $request->input('status');

        $jokiOrders = JokiOrder::with('user')
            ->when($query, function ($q) use ($query) {
                $q->where('invoice_id', 'like', "%{$query}%");
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->get()
            ->map(function ($order) {
                $order->type = 'joki';
                return $order;
            });

        $topupOrders = TopupOrder::with('user', 'items.product')
            ->when($query, function ($q) use ($query) {
                $q->where('invoice_id', 'like', "%{$query}%");
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->get()
            ->map(function ($order) {
                $order->type = 'topup';
                return $order;
            });

        $transactions = $jokiOrders->concat($topupOrders)->sortByDesc('created_at')->values();

        return $this->success($transactions, 'Daftar transaksi');
    }

    public function updateStatus(UpdateStatusRequest $request, $type, $id)
    {
        if ($type === 'joki') {
            $order = JokiOrder::findOrFail($id);
        } elseif ($type === 'topup') {
            $order = TopupOrder::findOrFail($id);
        } else {
            return $this->error('Tipe transaksi tidak valid', 400);
        }

        $data = ['status' => $request->status];

        if ($request->status === 'completed') {
            $data['confirmed_at'] = now();
        } elseif ($request->status === 'failed') {
            $data['rejection_reason'] = $request->rejection_reason;
        }

        $order->update($data);

        return $this->success(null, 'Status transaksi berhasil diperbarui');
    }
}
