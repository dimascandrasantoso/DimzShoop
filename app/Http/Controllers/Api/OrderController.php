<?php

namespace App\Http\Controllers\Api;

use App\Models\JokiOrder;
use App\Models\TopupOrder;
use App\Models\Product;
use App\Models\TopupOrderItem;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use App\Http\Resources\OrderResource;
use App\Http\Requests\Api\StoreOrderRequest;
use App\Http\Requests\Api\UploadProofRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $jokiOrders = JokiOrder::where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(function ($order) {
                $order->type = 'joki';
                return $order;
            });

        $topupOrders = TopupOrder::where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(function ($order) {
                $order->type = 'topup';
                return $order;
            });

        $orders = $jokiOrders->concat($topupOrders)->sortByDesc('created_at')->values();

        return $this->success(OrderResource::collection($orders), 'Daftar pesanan');
    }

    public function show($type, $id)
    {
        if ($type === 'joki') {
            $order = JokiOrder::where('user_id', Auth::id())->findOrFail($id);
            $order->type = 'joki';
        } elseif ($type === 'topup') {
            $order = TopupOrder::where('user_id', Auth::id())->findOrFail($id);
            $order->type = 'topup';
        } else {
            return $this->error('Tipe pesanan tidak valid', 400);
        }

        return $this->success(new OrderResource($order), 'Detail pesanan');
    }

    public function storeJoki(StoreOrderRequest $request)
    {
        $invoice = 'INV-JK-' . strtoupper(Str::random(8));

        $order = JokiOrder::create([
            'invoice_id' => $invoice,
            'user_id' => Auth::id(),
            'moonton_email' => $request->moonton_email,
            'moonton_password' => $request->moonton_password,
            'login_via' => $request->login_via ?? 'Moonton',
            'nickname_request_hero' => $request->nickname_request_hero,
            'from_rank' => $request->from_rank,
            'from_tier' => $request->from_tier,
            'from_star' => $request->from_star,
            'to_rank' => $request->to_rank,
            'to_tier' => $request->to_tier,
            'to_star' => $request->to_star,
            'payment_method' => $request->payment_method,
            'total_price' => $request->total_price,
            'status' => 'pending',
        ]);
        $order->type = 'joki';

        User::where('role', 'admin')->get()->each->notify(
            new NewOrderNotification('joki', $invoice, Auth::user()->name, $request->total_price)
        );

        return $this->success(new OrderResource($order), 'Pesanan joki berhasil dibuat', 201);
    }

    public function storeTopup(StoreOrderRequest $request)
    {
        $invoice = 'INV-TP-' . strtoupper(Str::random(8));

        $totalPrice = 0;
        $validItems = [];

        foreach ($request->items as $item) {
            $product = Product::findOrFail($item['product_id']);
            $qty = $item['quantity'] ?? 1;
            $totalPrice += $product->price * $qty;
            $validItems[] = [
                'product' => $product,
                'qty' => $qty,
            ];
        }

        $order = TopupOrder::create([
            'invoice_id' => $invoice,
            'user_id' => Auth::id(),
            'user_id_game' => $request->user_id_game,
            'zone_id_game' => $request->zone_id_game,
            'total_price' => $totalPrice,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
        ]);

        foreach ($validItems as $item) {
            TopupOrderItem::create([
                'topup_order_id' => $order->id,
                'product_id' => $item['product']->id,
                'quantity' => $item['qty'],
                'price_snapshot' => $item['product']->price,
            ]);
        }

        $order->type = 'topup';
        $order->load('items.product');

        User::where('role', 'admin')->get()->each->notify(
            new NewOrderNotification('topup', $invoice, Auth::user()->name, $totalPrice)
        );

        return $this->success(new OrderResource($order), 'Pesanan topup berhasil dibuat', 201);
    }

    public function uploadProof(UploadProofRequest $request, $type, $id)
    {
        if ($type === 'joki') {
            $order = JokiOrder::where('user_id', Auth::id())->findOrFail($id);
        } elseif ($type === 'topup') {
            $order = TopupOrder::where('user_id', Auth::id())->findOrFail($id);
        } else {
            return $this->error('Tipe pesanan tidak valid', 400);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');
        $order->update([
            'payment_proof' => $path,
            'status' => 'pending',
        ]);

        return $this->success([
            'payment_proof' => url('/simg/' . $path),
        ], 'Bukti pembayaran berhasil diupload');
    }

    public function receipt($type, $id)
    {
        if ($type === 'joki') {
            $order = JokiOrder::with('user')
                ->where('user_id', Auth::id())
                ->whereIn('status', ['completed', 'failed'])
                ->findOrFail($id);
        } elseif ($type === 'topup') {
            $order = TopupOrder::with('user', 'items.product', 'items.topupProduct')
                ->where('user_id', Auth::id())
                ->whereIn('status', ['completed', 'failed'])
                ->findOrFail($id);
        } else {
            return $this->error('Tipe pesanan tidak valid', 400);
        }

        return $this->success(new OrderResource($order), 'Receipt pesanan');
    }
}
