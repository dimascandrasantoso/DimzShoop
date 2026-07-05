@extends('layouts.admin')
@section('title', 'Manajemen Produk')
@section('content')
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 px-4 sm:px-0 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Produk</h1>
    </div>
    @if(request('category') !== 'Jasa Joki')
    <a href="{{ route('admin.products.create') }}" class="btn-primary flex items-center gap-2">
        <i class="fas fa-plus"></i> Tambah Produk
    </a>
    @else
    <a href="{{ route('admin.products.create-joki') }}" class="btn-primary flex items-center gap-2">
        <i class="fas fa-plus"></i> Tambah Tier
    </a>
    @endif
</div>

<div class="flex gap-2 mb-6">
    <a href="{{ route('admin.products.index') }}"
       class="px-5 py-2 rounded-lg text-sm font-medium transition-all
       {{ !request('category') ? 'bg-purple-600 text-white' : 'bg-white/5 text-gray-400 hover:bg-white/10' }}">
        <i class="fas fa-th-large mr-1"></i> Semua
    </a>
    <a href="{{ route('admin.products.index', ['category' => 'Topup Diamond', 'search' => request('search')]) }}"
       class="px-5 py-2 rounded-lg text-sm font-medium transition-all flex items-center gap-1
       {{ request('category') == 'Topup Diamond' ? 'bg-purple-600 text-white' : 'bg-white/5 text-gray-400 hover:bg-white/10' }}">
        <i class="fas fa-gem"></i> Topup Diamond
    </a>
    <a href="{{ route('admin.products.index', ['category' => 'Jasa Joki']) }}"
       class="px-5 py-2 rounded-lg text-sm font-medium transition-all flex items-center gap-1
       {{ request('category') == 'Jasa Joki' ? 'bg-purple-600 text-white' : 'bg-white/5 text-gray-400 hover:bg-white/10' }}">
        <i class="fas fa-trophy"></i> Jasa Joki
    </a>
</div>

@if(request('category') == 'Jasa Joki')
    {{-- Tabel Jasa Joki (dari joki_products) --}}
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="table-header">
                        <th class="text-left p-4">Logo</th>
                        <th class="text-left p-4">Tier / Rank</th>
                        <th class="text-left p-4">Harga</th>
                        <th class="text-left p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jokiProducts as $jp)
                    <tr class="table-row">
                        <td class="p-4">
                            @if($jp->logo)
                                <img src="{{ $jp->logo_url }}" alt="{{ $jp->name }}"
                                     class="w-10 h-10 rounded-lg object-cover border border-gray-700">
                            @else
                                <div class="w-10 h-10 rounded-lg neon-bg flex items-center justify-center text-white text-sm">
                                    <i class="{{ $jp->icon_class ?? 'fa-solid fa-trophy' }}"></i>
                                </div>
                            @endif
                        </td>
                        <td class="p-4">
                            <div class="font-medium text-white">{{ $jp->name }}</div>
                        </td>
                        <td class="p-4">
                            <span class="text-gaming-neonGold font-bold">Rp {{ number_format($jp->price, 0, ',', '.') }}</span>
                        </td>
                        <td class="p-4">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.products.edit-joki', $jp) }}"
                                   class="px-3 py-1.5 rounded-lg bg-blue-500/20 text-blue-400 hover:bg-blue-500/30 text-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy-joki', $jp) }}" method="POST"
                                      onsubmit="return confirm('Hapus tier {{ $jp->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500/30 text-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-8 text-center text-gray-500">
                            <i class="fas fa-trophy text-4xl mb-3 block"></i>
                            Belum ada data tier joki
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@else
    {{-- Tabel Produk (Topup Diamond / Semua) --}}
    <form method="GET" class="flex flex-wrap gap-3 mb-6">
        <input type="hidden" name="category" value="{{ request('category') }}">
        <div class="relative flex-1">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
            <input type="text" name="search" placeholder="Cari produk..." value="{{ request('search') }}"
                   class="input-field pl-10">
        </div>
        @if(request('search') || request('category'))
            <a href="{{ route('admin.products.index') }}" class="btn-primary flex items-center gap-2 bg-gray-600 hover:bg-gray-500">
                <i class="fas fa-times"></i> Reset
            </a>
        @endif
    </form>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="table-header">
                        <th class="text-left p-4">Foto</th>
                        <th class="text-left p-4">Nama Produk</th>
                        <th class="text-left p-4">Kategori</th>
                        <th class="text-left p-4">Harga</th>
                        <th class="text-left p-4">Stok</th>
                        <th class="text-left p-4">Status</th>
                        <th class="text-left p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr class="table-row">
                        <td class="p-4">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                     class="w-10 h-10 rounded-lg object-cover border border-gray-700">
                            @else
                                <div class="w-10 h-10 rounded-lg neon-bg flex items-center justify-center text-white text-sm">
                                    <i class="fas fa-gem"></i>
                                </div>
                            @endif
                        </td>
                        <td class="p-4">
                            <div class="font-medium text-white">{{ $product->name }}</div>
                        </td>
                        <td class="p-4">
                            <span class="badge {{ $product->category == 'Topup Diamond' ? 'badge-completed' : 'badge-processing' }}">
                                {{ $product->category }}
                            </span>
                        </td>
                        <td class="p-4 text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="p-4">
                            <span class="{{ $product->stock > 0 ? 'text-emerald-400' : 'text-red-400' }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td class="p-4">
                            <span class="badge {{ $product->status == 'active' ? 'badge-completed' : 'badge-failed' }}">
                                {{ $product->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="px-3 py-1.5 rounded-lg bg-blue-500/20 text-blue-400 hover:bg-blue-500/30 text-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                      onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500/30 text-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-500">
                            <i class="fas fa-box-open text-4xl mb-3 block"></i>
                            Belum ada produk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($products) && $products->hasPages())
        <div class="p-4 border-t border-white/5">
            {{ $products->links() }}
        </div>
        @endif
    </div>
@endif
@endsection
