<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi - DimzStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background: #0B0F19; color: #e2e8f0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.04); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.06); border-radius: 12px; }
        .glass-card { background: rgba(255, 255, 255, 0.04); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.06); border-radius: 12px; }
        .btn-primary { background: linear-gradient(135deg, #7c3aed, #6d28d9); color: white; padding: 8px 20px; border-radius: 8px; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary:hover { background: linear-gradient(135deg, #6d28d9, #5b21b6); }
        .alert-success { background: rgba(5, 150, 105, 0.12); border: 1px solid rgba(5, 150, 105, 0.25); color: #34d399; padding: 14px 18px; border-radius: 12px; display: flex; align-items: center; gap: 12px; font-size: 0.875rem; backdrop-filter: blur(8px); }
        @media print { body { background: white; color: black; } .glass, .glass-card { border-color: #ddd; background: white; } .btn-primary, nav { display: none !important; } }
    </style>
</head>
<body class="min-h-screen pb-10">
    <nav class="sticky top-0 z-50 glass border-b border-white/5 px-6 py-3 backdrop-blur-md">
        <div class="max-w-2xl mx-auto flex items-center justify-between">
            <a href="{{ route('user.orders.index') }}" class="flex items-center gap-2 text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-arrow-left"></i>
                <span class="font-medium">Kembali ke Pesanan</span>
            </a>
            <a href="{{ route('logout') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-red-500/15 text-red-400 hover:bg-red-500/25 text-sm font-medium transition-all">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>

    <div class="max-w-2xl mx-auto px-4 pt-8">
        <div class="glass-card overflow-hidden">
            <div class="p-8 text-center border-b border-white/5">
                @if($order->status == 'failed')
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-red-500/20 flex items-center justify-center">
                    <i class="fas fa-times-circle text-3xl text-red-400"></i>
                </div>
                <h1 class="text-2xl font-bold text-white mb-1">STRUK TRANSAKSI</h1>
                <div class="inline-block px-4 py-1.5 rounded-full bg-red-500/20 text-red-400 font-semibold text-sm">
                    <i class="fas fa-times-circle mr-1"></i> GAGAL / DITOLAK
                </div>
                @else
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-emerald-500/20 flex items-center justify-center">
                    <i class="fas fa-check-circle text-3xl text-emerald-400"></i>
                </div>
                <h1 class="text-2xl font-bold text-white mb-1">STRUK TRANSAKSI</h1>
                <div class="inline-block px-4 py-1.5 rounded-full bg-emerald-500/20 text-emerald-400 font-semibold text-sm">
                    <i class="fas fa-check-circle mr-1"></i> SUCCESS / BERHASIL
                </div>
                @endif
            </div>

            <div class="p-6 space-y-6">
                <div>
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-3">DATA USER</h2>
                    <div class="rounded-lg p-4 space-y-2" style="background: rgba(255,255,255,0.03);">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Nama User</span>
                            <span class="text-white font-medium">{{ $order->user->name ?? 'N/A' }}</span>
                        </div>
                        @if($type == 'topup')
                        <div class="flex justify-between">
                            <span class="text-gray-400">ID ML</span>
                            <span class="text-white font-medium">{{ $order->user_id_game }}</span>
                        </div>
                        @endif
                        @if($type == 'joki')
                        <div class="flex justify-between">
                            <span class="text-gray-400">Email Moonton</span>
                            <span class="text-white font-medium">{{ $order->moonton_email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Nickname Request</span>
                            <span class="text-white font-medium">{{ $order->nickname_request_hero ?? '-' }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <div>
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-3">DETAIL PEMBELIAN</h2>
                    <div class="rounded-lg p-4 space-y-2" style="background: rgba(255,255,255,0.03);">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Nama Produk/Jasa</span>
                            <span class="text-white font-medium">
                                @if($type == 'joki')
                                    Jasa Joki Rank {{ $order->from_rank }} -> {{ $order->to_rank }}
                                @else
                                    Topup Diamond
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Kategori</span>
                            <span class="text-white font-medium">{{ $type == 'joki' ? 'Jasa Joki' : 'Topup Diamond' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Detail Pesanan</span>
                            <span class="text-white font-medium text-right">
                                @if($type == 'joki')
                                    {{ $order->from_rank }} ({{ $order->from_star }} star) -> {{ $order->to_rank }} ({{ $order->to_star }} star)
                                @else
                                    @foreach($order->items as $item)
                                        <div>{{ $item->product_display_name }} x {{ $item->quantity }}</div>
                                    @endforeach
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Jumlah Item</span>
                            <span class="text-white font-medium">
                                @if($type == 'joki') 1 @else {{ $order->items->sum('quantity') }} @endif
                            </span>
                        </div>
                        <div class="flex justify-between pt-2" style="border-top: 1px solid rgba(255,255,255,0.05);">
                            <span class="text-gray-300 font-semibold">Total Pembayaran</span>
                            <span class="text-white font-bold text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-3">INFORMASI TRANSAKSI</h2>
                    <div class="rounded-lg p-4 space-y-2" style="background: rgba(255,255,255,0.03);">
                        <div class="flex justify-between">
                            <span class="text-gray-400">ID Transaksi</span>
                            <span class="text-white font-mono text-sm">{{ $order->invoice_id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Tanggal Transaksi Dibuat</span>
                            <span class="text-white">{{ $order->created_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Waktu Transaksi Dibuat</span>
                            <span class="text-white">{{ $order->created_at->format('H:i') }} WIB</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Tanggal Transaksi Dikonfirmasi</span>
                            <span class="text-white">{{ $order->confirmed_at ? $order->confirmed_at->format('d/m/Y') : '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Waktu Transaksi Dikonfirmasi</span>
                            <span class="text-white">{{ $order->confirmed_at ? $order->confirmed_at->format('H:i') . ' WIB' : '-' }}</span>
                        </div>
                    </div>
                </div>

                @if($order->status == 'failed')
                <div style="background: rgba(220,38,38,0.12);border:1px solid rgba(220,38,38,0.25);color:#f87171;padding:14px 18px;border-radius:12px;display:flex;align-items:center;gap:12px;font-size:0.875rem;backdrop-filter:blur(8px);justify-content:center;">
                    <i class="fas fa-times-circle"></i>
                    <div class="text-center">
                        <p class="font-semibold">Transaksi Ditolak</p>
                        @if($order->rejection_reason)
                            <p class="text-xs mt-1 opacity-80">{{ $order->rejection_reason }}</p>
                        @endif
                    </div>
                </div>
                @else
                <div class="alert-success justify-center">
                    <i class="fas fa-check-circle"></i>
                    Pembayaran telah dikonfirmasi dan transaksi dinyatakan berhasil.
                </div>
                @endif


            </div>
        </div>
    </div>
</body>
</html>
