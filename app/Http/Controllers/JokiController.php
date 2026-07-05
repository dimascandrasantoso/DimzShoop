<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JokiController extends Controller
{
    /**
     * Menangani input form joki (POST)
     */
    public function store(Request $request)
    {
        // 1. Validasi data input dari form joki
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

        // Menggunakan session()->put() agar data tetap utuh meskipun halaman payment di-refresh
        session()->put('orderData', $validated);

        // 2. Redirect secara aman (GET) ke halaman payment khusus joki
        return redirect()->route('joki.payment.page');
    }

    public function paymentPage()
{
    $sessionData = session('orderData');

    if (!$sessionData) {
        return redirect()->back()->with('error', 'Silakan isi form order terlebih dahulu.');
    }

    // Ubah data array session menjadi object
    $order = (object) $sessionData;
    
    // Set default value untuk view blade agar tidak undefined
    $type = 'joki';
    $invoice_id = 'INV-' . strtoupper(uniqid());

    return view('dashboard.payment', compact('order', 'type', 'invoice_id'));
}
}