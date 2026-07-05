@extends('layouts.admin')
@section('title', 'Detail User')
@section('content')
<div class="mb-6">
    <a href="{{ route('admin.users.index') }}" class="text-gray-400 hover:text-white flex items-center gap-2 mb-4">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <h1 class="text-2xl font-bold text-white">Detail User</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1">
        <div class="glass-card p-6 text-center">
            @if($user->photo_url)
                <img src="{{ $user->photo_url }}" alt=""
                     class="w-20 h-20 rounded-full object-cover border-2 border-gaming-neonBlue/30 mx-auto mb-4">
            @else
                <div class="w-20 h-20 rounded-full neon-bg flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            <h2 class="text-xl font-bold text-white">{{ $user->name }}</h2>
            <p class="text-gray-400">{{ $user->email }}</p>
            <div class="mt-4 flex justify-center gap-2">
                <span class="badge {{ $user->role == 'admin' ? 'badge-completed' : ($user->role == 'staff' ? 'badge-processing' : 'badge-pending') }}">
                    {{ ucfirst($user->role) }}
                </span>
                <span class="badge {{ $user->status == 'active' ? 'badge-completed' : 'badge-failed' }}">
                    {{ $user->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            @if($user->role !== 'admin')
            <div class="mt-4 space-y-3">
                <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full py-2 rounded-lg {{ $user->status == 'active' ? 'bg-red-500/20 text-red-400 hover:bg-red-500/30' : 'bg-emerald-500/20 text-emerald-400 hover:bg-emerald-500/30' }}">
                        <i class="fas {{ $user->status == 'active' ? 'fa-ban' : 'fa-check' }} mr-2"></i>
                        {{ $user->status == 'active' ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                    </button>
                </form>
                @if($user->status !== 'active')
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                      onsubmit="return confirm('Yakin hapus akun {{ $user->name }}? Data tidak bisa dikembalikan.')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="w-full py-2 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500/30">
                        <i class="fas fa-trash mr-2"></i> Hapus Akun
                    </button>
                </form>
                @endif
            </div>
            @endif
        </div>
    </div>

    <div class="lg:col-span-2 space-y-6">
        <div class="glass-card p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Informasi Akun</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-400 text-sm">Nama</p>
                    <p class="text-white">{{ $user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Email</p>
                    <p class="text-white">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Role</p>
                    <p class="text-white capitalize">{{ $user->role }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Status</p>
                    <p class="text-white capitalize">{{ $user->status }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Tanggal Registrasi</p>
                    <p class="text-white">{{ $user->created_at->format('d F Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">No. HP</p>
                    <p class="text-white">{{ $user->phone ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Terakhir Update</p>
                    <p class="text-white">{{ $user->updated_at->format('d F Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="glass-card p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Riwayat Transaksi</h3>
            @php
                $jokiOrders = $user->jokiOrders()->latest()->take(5)->get();
                $topupOrders = $user->topupOrders()->latest()->take(5)->get();
                $allOrders = collect();
                foreach ($jokiOrders as $o) {
                    $allOrders->push(['invoice' => $o->invoice_id, 'category' => 'Jasa Joki', 'total' => $o->total_price, 'status' => $o->status, 'date' => $o->created_at]);
                }
                foreach ($topupOrders as $o) {
                    $allOrders->push(['invoice' => $o->invoice_id, 'category' => 'Topup Diamond', 'total' => $o->total_price, 'status' => $o->status, 'date' => $o->created_at]);
                }
                $allOrders = $allOrders->sortByDesc('date')->take(5);
            @endphp
            @if($allOrders->count() > 0)
                <div class="space-y-3">
                    @foreach($allOrders as $order)
                    <div class="flex items-center justify-between p-3 rounded-lg bg-white/5">
                        <div>
                            <div class="text-white text-sm font-mono">{{ $order['invoice'] }}</div>
                            <div class="text-gray-400 text-xs">{{ $order['category'] }} - {{ $order['date']->format('d/m/Y') }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-white text-sm">Rp {{ number_format($order['total'], 0, ',', '.') }}</div>
                            <span class="badge badge-{{ $order['status'] }} text-xs">{{ ucfirst($order['status']) }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Belum ada transaksi</p>
            @endif
        </div>
    </div>
</div>
@endsection
