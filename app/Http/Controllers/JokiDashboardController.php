<?php

namespace App\Http\Controllers;

use App\Models\JokiProduct;
use App\Models\JokiOrder;
use App\Models\Product;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class JokiDashboardController extends Controller
{
    public function index() {
        $ranks = JokiProduct::all();
        $jokiProducts = JokiProduct::orderBy('price')->get();
        return view('dashboard.joki', compact('ranks', 'jokiProducts'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk melanjutkan pemesanan.');
        }

        // 1. Validasi semua data yang masuk dari form joki
        $validated = $request->validate([
            'email_moonton'          => 'required|string',
            'password_moonton'       => 'required|string',
            'login_via'              => 'required|string',
            'nickname_request_hero'  => 'nullable|string',
            'from_rank'              => 'required|string',
            'from_tier'              => 'nullable|string',
            'from_star'              => 'required|numeric',
            'to_rank'                => 'required|string',
            'to_tier'                => 'nullable|string',
            'to_star'                => 'required|numeric',
            'payment_method'         => 'required|string',
            'total_price'            => 'required|numeric', 
        ]);

        // Generate Invoice ID unik untuk Joki
        $invoice = 'INV-JK-' . strtoupper(Str::random(8));

        JokiOrder::create([
            'invoice_id'            => $invoice,
            'user_id'               => Auth::id(),
            'moonton_email'         => $request->email_moonton,
            'moonton_password'      => $request->password_moonton,
            'login_via'             => $request->login_via,
            'nickname_request_hero' => $request->nickname_request_hero,
            'from_rank'             => $request->from_rank,
            'from_tier'             => $request->from_tier,
            'from_star'             => $request->from_star,
            'to_rank'               => $request->to_rank,
            'to_tier'               => $request->to_tier,
            'to_star'               => $request->to_star,
            'payment_method'        => $request->payment_method,
            'total_price'           => $request->total_price,
            'status'                => 'pending'
        ]);

        // Notifikasi admin
        User::where('role', 'admin')->get()->each->notify(
            new NewOrderNotification('joki', $invoice, Auth::user()->name, $request->total_price)
        );

        // 3. Mengarah ke rute pembayaran terpusat yang sama dengan Top Up
        return redirect()->route('payment.show', ['invoice_id' => $invoice]);
    }

    public function paymentPage()
    {
        // Mengambil data dari session
        $orderData = session()->get('orderData');

        // Jika data kosong, gagalkan pemuatan halaman secara aman
        if (!$orderData) {
            return redirect()->back()->with('error', 'Silakan isi form order terlebih dahulu.');
        }

        $order = (object) $orderData;

        // Mendefinisikan variabel pendukung untuk kebutuhan blade Anda
        $type = 'joki';
        $invoice_id = $order->invoice ?? 'INV-' . strtoupper(Str::random(8));

        // MENGIRIM KETIGA VARIABEL SEKALIGUS
        return view('dashboard.payment', compact('order', 'type', 'invoice_id'));
    }
}