<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya | DimzStore</title>
    <link rel="icon" href="{{ asset('assets/images/logotoko.png') }}" type="image/png">
    </head>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background: #0B0F19; color: #e2e8f0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.04); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.06); border-radius: 12px; }
        .badge { padding: 4px 12px; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .badge-pending { background: rgba(234, 179, 8, 0.15); color: #fbbf24; }
        .badge-completed { background: rgba(5, 150, 105, 0.15); color: #34d399; }
        .badge-failed { background: rgba(220, 38, 38, 0.15); color: #f87171; }
        .badge-processing { background: rgba(59, 130, 246, 0.15); color: #60a5fa; }
        .btn-primary { background: linear-gradient(135deg, #7c3aed, #6d28d9); color: white; padding: 8px 20px; border-radius: 8px; transition: all 0.2s; }
        .btn-primary:hover { background: linear-gradient(135deg, #6d28d9, #5b21b6); }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0B0F19; }
        ::-webkit-scrollbar-thumb { background: #7c3aed; border-radius: 3px; }
    </style>
</head>
<body class="min-h-screen">
    <nav class="sticky top-0 z-50 glass border-b border-white/5 px-6 py-3 backdrop-blur-md">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <a href="{{ route('welcome') }}" class="flex items-center gap-2 text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-arrow-left"></i>
                <span class="font-medium">Kembali ke Website</span>
            </a>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-500">Pesanan Saya</span>
                <a href="{{ route('logout') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-red-500/15 text-red-400 hover:bg-red-500/25 text-sm font-medium transition-all">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-white">Pesanan Saya</h1>
        </div>

        <div class="space-y-4">
            @forelse($orders as $item)
            <div class="glass p-5">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-white font-mono font-semibold text-sm">{{ $item['invoice_id'] }}</span>
                            <span class="badge badge-{{ $item['status'] }}">{{ ucfirst($item['status']) }}</span>
                            <span class="badge {{ $item['category'] == 'Topup Diamond' ? 'badge-completed' : 'badge-processing' }}">{{ $item['category'] }}</span>
                        </div>
                        <div class="text-gray-400 text-sm">{{ $item['product_detail'] }}</div>
                        <div class="text-gray-500 text-xs mt-1">{{ $item['created_at']->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <div class="text-white font-semibold">Rp {{ number_format($item['total_price'], 0, ',', '.') }}</div>
                        </div>
                        <div class="flex gap-2">
                            @if($item['status'] == 'pending')
                                @if($item['payment_proof'])
                                    <span class="px-3 py-1.5 rounded-lg bg-yellow-500/15 text-yellow-400 text-sm flex items-center gap-1">
                                        <i class="fas fa-clock"></i> Menunggu
                                    </span>
                                @else
                                    <button onclick="openUploadModal('{{ $item['type'] }}', {{ $item['id'] }})"
                                            class="btn-primary text-sm px-4 py-2 flex items-center gap-1">
                                        <i class="fas fa-upload"></i> Upload
                                    </button>
                                @endif
                            @elseif($item['status'] == 'completed')
                                <a href="{{ route('user.orders.receipt', ['type' => $item['type'], 'id' => $item['id']]) }}"
                                   class="px-4 py-2 rounded-lg bg-emerald-500/15 text-emerald-400 hover:bg-emerald-500/25 text-sm flex items-center gap-1 transition-all">
                                    <i class="fas fa-receipt"></i> Lihat Struk
                                </a>
                            @elseif($item['status'] == 'failed')
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('user.orders.receipt', ['type' => $item['type'], 'id' => $item['id']]) }}"
                                       class="px-4 py-2 rounded-lg bg-red-500/15 text-red-400 hover:bg-red-500/25 text-sm flex items-center gap-1 transition-all">
                                        <i class="fas fa-receipt"></i> Lihat Struk
                                    </a>
                                    <div class="relative group">
                                        <span class="px-3 py-1.5 rounded-lg bg-red-500/15 text-red-400 text-sm flex items-center gap-1 cursor-help">
                                            <i class="fas fa-times-circle"></i> Ditolak
                                        </span>
                                        @if($item['order']->rejection_reason ?? false)
                                            <div class="absolute bottom-full right-0 mb-2 w-64 p-3 rounded-xl bg-gray-800 border border-gray-700 text-xs text-red-300 leading-relaxed hidden group-hover:block shadow-xl z-10">
                                                <i class="fas fa-info-circle mr-1"></i> {{ $item['order']->rejection_reason }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="glass p-12 text-center">
                <i class="fas fa-shopping-bag text-5xl text-gray-600 mb-4 block"></i>
                <p class="text-gray-400">Belum ada pesanan</p>
                <a href="{{ route('login') }}" class="btn-primary inline-block mt-4">Mulai Belanja</a>
            </div>
            @endforelse
        </div>
    </div>

    <div id="uploadModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60">
        <div class="glass p-6 w-full max-w-md mx-4">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-white">Upload Bukti Pembayaran</h3>
                <button onclick="closeUploadModal()" class="text-gray-400 hover:text-white"><i class="fas fa-times"></i></button>
            </div>
            <form id="uploadForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Pilih gambar bukti pembayaran (max 2MB, jpg/png)</label>
                    <div class="border-2 border-dashed border-purple-500/30 rounded-lg p-6 text-center cursor-pointer hover:border-purple-500/50 transition"
                         onclick="document.getElementById('proofInput').click()">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-500 mb-2"></i>
                        <p class="text-gray-400 text-sm" id="fileName">Klik untuk upload</p>
                    </div>
                    <input type="file" name="payment_proof" id="proofInput" accept="image/jpeg,image/png,image/jpg"
                           class="hidden" onchange="document.getElementById('fileName').textContent = this.files[0].name">
                    @error('payment_proof') <p class="field-error" style="display:flex;align-items:center;gap:4px;margin-top:4px;font-size:0.75rem;color:#f87171"><i class="fas fa-info-circle" style="font-size:0.7rem"></i> {{ $message }}</p> @enderror
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeUploadModal()" class="px-4 py-2 rounded-lg bg-gray-600 text-white">Batal</button>
                    <button type="submit" class="btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openUploadModal(type, id) {
        document.getElementById('uploadForm').action = `/user/orders/${type}/${id}/upload-proof`;
        document.getElementById('uploadModal').classList.remove('hidden');
    }
    function closeUploadModal() {
        document.getElementById('uploadModal').classList.add('hidden');
    }
    </script>
</body>
</html>
