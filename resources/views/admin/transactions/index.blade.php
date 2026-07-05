@extends('layouts.admin')
@section('title', 'Transaksi')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-white">Pesanan</h1>
    <p class="text-gray-400 mt-1">Transaksi pembayaran</p>
</div>

<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <div class="relative flex-1">
        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
        <input type="text" name="search" placeholder="Cari invoice..." value="{{ request('search') }}"
               class="input-field pl-10">
    </div>
    <select name="status" class="input-field w-full sm:w-48" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Success</option>
        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
    </select>
    @if(request('search') || request('status'))
        <a href="{{ route('admin.transactions.index') }}" class="btn-primary flex items-center gap-2 bg-gray-600 hover:bg-gray-500">
            <i class="fas fa-times"></i> Reset
        </a>
    @endif
</form>

<div class="glass-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="table-header">
                    <th class="text-left p-4">Invoice</th>
                    <th class="text-left p-4">User</th>
                    <th class="text-left p-4">Kategori</th>
                    <th class="text-left p-4">Detail</th>
                    <th class="text-left p-4">Total</th>
                    <th class="text-left p-4">Bukti</th>
                    <th class="text-left p-4">Status</th>
                    <th class="text-left p-4">Tanggal</th>
                    <th class="text-left p-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $t)
                <tr class="table-row">
                    <td class="p-4">
                        <span class="text-white font-mono text-sm">{{ $t['invoice_id'] }}</span>
                    </td>
                    <td class="p-4 text-white">{{ $t['user_name'] }}</td>
                    <td class="p-4">
                        <span class="badge {{ $t['category'] == 'Topup Diamond' ? 'badge-completed' : 'badge-processing' }}">
                            {{ $t['category'] }}
                        </span>
                    </td>
                    <td class="p-4 text-gray-300 text-sm">{{ Str::limit($t['product_detail'], 30) }}</td>
                    <td class="p-4 text-white">Rp {{ number_format($t['total_price'], 0, ',', '.') }}</td>
                    <td class="p-4">
                        @if($t['payment_proof'])
                            <a href="{{ url('/simg/' . $t['payment_proof']) }}" target="_blank"
                               class="text-purple-400 hover:text-purple-300 underline text-sm">
                                <i class="fas fa-image"></i> Lihat
                            </a>
                        @else
                            <span class="text-gray-500 text-sm">-</span>
                        @endif
                    </td>
                    <td class="p-4">
                        <span class="badge badge-{{ $t['status'] }}">
                            {{ ucfirst($t['status']) }}
                        </span>
                    </td>
                    <td class="p-4 text-gray-400 text-sm">
                        {{ $t['created_at']->format('d/m/Y H:i') }}
                    </td>
                    <td class="p-4">
                        <div class="flex gap-2">
                            <button onclick="openModal('{{ $t['type'] }}', {{ $t['id'] }}, '{{ $t['status'] }}')"
                                    class="px-3 py-1.5 rounded-lg bg-purple-500/20 text-purple-400 hover:bg-purple-500/30 text-sm">
                                <i class="fas fa-cog"></i> Ubah
                            </button>
                            <button onclick="confirmDelete('{{ $t['type'] }}', {{ $t['id'] }})"
                                    class="px-3 py-1.5 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500/30 text-sm">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="p-8 text-center text-gray-500">
                        <i class="fas fa-receipt text-4xl mb-3 block"></i>
                        Belum ada transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="statusModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60">
    <div class="glass-card p-6 w-full max-w-md mx-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-white">Ubah Status Transaksi</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="statusForm" method="POST">
            @csrf
            <input type="hidden" name="status" id="selectedStatus">
            <div class="space-y-3">
                <button type="button" onclick="selectStatus('pending')"
                        class="w-full p-3 rounded-lg border border-yellow-500/30 text-yellow-400 hover:bg-yellow-500/10 text-left">
                    <i class="fas fa-clock mr-2"></i> Pending
                </button>
                <button type="button" onclick="selectStatus('completed')"
                        class="w-full p-3 rounded-lg border border-emerald-500/30 text-emerald-400 hover:bg-emerald-500/10 text-left">
                    <i class="fas fa-check-circle mr-2"></i> Success / Dikonfirmasi
                </button>
                <button type="button" onclick="selectStatus('failed')"
                        class="w-full p-3 rounded-lg border border-red-500/30 text-red-400 hover:bg-red-500/10 text-left">
                    <i class="fas fa-times-circle mr-2"></i> Failed / Ditolak
                </button>
            </div>
            <div id="rejectionField" class="mt-4 hidden">
                <label class="block text-sm font-medium text-gray-300 mb-1">Alasan Penolakan</label>
                <textarea name="rejection_reason" rows="3" class="input-field" placeholder="Masukkan alasan penolakan..."></textarea>
            </div>
            <div class="mt-4 flex justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-lg bg-gray-600 text-white">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openModal(type, id, currentStatus) {
    const form = document.getElementById('statusForm');
    form.action = `/admin/transactions/${type}/${id}/status`;
    document.getElementById('selectedStatus').value = currentStatus;
    document.getElementById('rejectionField').classList.add('hidden');
    document.getElementById('statusModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('statusModal').classList.add('hidden');
}

function selectStatus(status) {
    document.getElementById('selectedStatus').value = status;
    document.getElementById('rejectionField').classList.toggle('hidden', status !== 'failed');
}

function confirmDelete(type, id) {
    if (confirm('Yakin ingin menghapus pesanan ini? Tindakan ini tidak dapat dibatalkan.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/transactions/${type}/${id}`;
        form.innerHTML = '@csrf @method("DELETE")';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
@endsection
