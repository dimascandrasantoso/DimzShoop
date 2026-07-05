<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JokiOrder;
use App\Models\TopupOrder;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('search');
        $status = $request->input('status');

        $jokiOrders = JokiOrder::with('user')
            ->where('is_hidden', false)
            ->when($query, function ($q) use ($query) {
                $q->where('invoice_id', 'like', "%{$query}%");
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'invoice_id' => $order->invoice_id,
                    'user_name' => $order->user->name ?? 'N/A',
                    'category' => 'Jasa Joki',
                    'product_detail' => $order->from_rank . ' -> ' . $order->to_rank,
                    'total_price' => $order->total_price,
                    'payment_proof' => $order->payment_proof,
                    'status' => $order->status,
                    'created_at' => $order->created_at,
                    'type' => 'joki',
                    'order' => $order,
                ];
            });

        $topupOrders = TopupOrder::with('user', 'items.product', 'items.topupProduct')
            ->where('is_hidden', false)
            ->when($query, function ($q) use ($query) {
                $q->where('invoice_id', 'like', "%{$query}%");
            })
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->get()
            ->map(function ($order) {
                $productNames = $order->items->map(function ($item) {
                    return $item->product_display_name;
                })->implode(', ');

                return [
                    'id' => $order->id,
                    'invoice_id' => $order->invoice_id,
                    'user_name' => $order->user->name ?? 'N/A',
                    'category' => 'Topup Diamond',
                    'product_detail' => $productNames ?: $order->user_id_game,
                    'total_price' => $order->total_price,
                    'payment_proof' => $order->payment_proof,
                    'status' => $order->status,
                    'created_at' => $order->created_at,
                    'type' => 'topup',
                    'order' => $order,
                ];
            });

        $transactions = $jokiOrders->concat($topupOrders)->sortByDesc('created_at');

        return view('admin.transactions.index', compact('transactions'));
    }

    public function show($type, $id)
    {
        if ($type === 'joki') {
            $order = JokiOrder::with('user')->findOrFail($id);
            return view('admin.transactions.show', compact('order', 'type'));
        } else {
            $order = TopupOrder::with('user', 'items.product', 'items.topupProduct')->findOrFail($id);
            return view('admin.transactions.show', compact('order', 'type'));
        }
    }

    public function updateStatus(Request $request, $type, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,completed,failed',
            'rejection_reason' => 'required_if:status,failed|nullable|string',
        ]);

        if ($type === 'joki') {
            $order = JokiOrder::findOrFail($id);
        } else {
            $order = TopupOrder::findOrFail($id);
        }

        $data = ['status' => $request->status];

        if ($request->status === 'completed') {
            $data['confirmed_at'] = now();
        } elseif ($request->status === 'failed') {
            $data['rejection_reason'] = $request->rejection_reason;
        }

        $order->update($data);

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function destroy($type, $id)
    {
        if ($type === 'joki') {
            JokiOrder::where('id', $id)->update(['is_hidden' => true]);
        } else {
            TopupOrder::where('id', $id)->update(['is_hidden' => true]);
        }

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Pesanan berhasil disembunyikan dari dashboard admin.');
    }
}
