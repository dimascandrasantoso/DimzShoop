@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-white">Dashboard</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    <div class="stat-card">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-purple-500/20 flex items-center justify-center">
                <i class="fas fa-users text-purple-400"></i>
            </div>
            <span class="text-2xl font-bold text-white">{{ $totalUsers }}</span>
        </div>
        <div class="text-sm text-gray-400">Total User</div>
    </div>
    <div class="stat-card">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-blue-500/20 flex items-center justify-center">
                <i class="fas fa-box text-blue-400"></i>
            </div>
            <span class="text-2xl font-bold text-white">{{ $totalProducts }}</span>
        </div>
        <div class="text-sm text-gray-400">Total Produk</div>
    </div>
    <div class="stat-card">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-cyan-500/20 flex items-center justify-center">
                <i class="fas fa-shopping-cart text-cyan-400"></i>
            </div>
            <span class="text-2xl font-bold text-white">{{ $totalOrders }}</span>
        </div>
        <div class="text-sm text-gray-400">Total Order</div>
    </div>
    <div class="stat-card">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-emerald-500/20 flex items-center justify-center">
                <i class="fas fa-check-circle text-emerald-400"></i>
            </div>
            <span class="text-2xl font-bold text-white">{{ $totalSuccess }}</span>
        </div>
        <div class="text-sm text-gray-400">Transaksi Berhasil</div>
    </div>
    <div class="stat-card">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-yellow-500/20 flex items-center justify-center">
                <i class="fas fa-clock text-yellow-400"></i>
            </div>
            <span class="text-2xl font-bold text-white">{{ $totalPending }}</span>
        </div>
        <div class="text-sm text-gray-400">Transaksi Pending</div>
    </div>
    <div class="stat-card">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-rose-500/20 flex items-center justify-center">
                <i class="fas fa-money-bill-wave text-rose-400"></i>
            </div>
            <span class="text-2xl font-bold text-white">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
        </div>
        <div class="text-sm text-gray-400">Total Pendapatan</div>
    </div>
</div>

<div class="glass-card p-6">
    <h2 class="text-lg font-semibold text-white mb-4">Grafik Transaksi (6 Bulan Terakhir)</h2>
    <canvas id="transactionChart" height="100"></canvas>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('transactionChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($transactionsData['labels']),
        datasets: [{
            label: 'Jumlah Transaksi',
            data: @json($transactionsData['data']),
            borderColor: '#a78bfa',
            backgroundColor: 'rgba(167, 139, 250, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#a78bfa',
            pointBorderColor: '#7c3aed',
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { labels: { color: '#94a3b8' } }
        },
        scales: {
            x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } },
            y: { ticks: { color: '#94a3b8', stepSize: 1 }, grid: { color: 'rgba(255,255,255,0.05)' } }
        }
    }
});
</script>
@endpush
