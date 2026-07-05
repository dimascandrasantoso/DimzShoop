@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('content')
<div class="mb-6">
    <a href="{{ route('admin.products.index') }}" class="text-gray-400 hover:text-white flex items-center gap-2 mb-4">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <h1 class="text-2xl font-bold text-white">Edit Produk</h1>
</div>

<div class="glass-card p-6 max-w-2xl">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="input-field" required>
                @error('name') <p class="field-error"><i class="fas fa-info-circle"></i> {{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Kategori</label>
                <select name="category" class="input-field" required>
                    <option value="Topup Diamond" {{ old('category', $product->category) == 'Topup Diamond' ? 'selected' : '' }}>Topup Diamond</option>
                    <option value="Jasa Joki" {{ old('category', $product->category) == 'Jasa Joki' ? 'selected' : '' }}>Jasa Joki</option>
                </select>
                @error('category') <p class="field-error"><i class="fas fa-info-circle"></i> {{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" class="input-field" required>
                @error('price') <p class="field-error"><i class="fas fa-info-circle"></i> {{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="input-field" required>
                @error('stock') <p class="field-error"><i class="fas fa-info-circle"></i> {{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Deskripsi</label>
                <textarea name="description" rows="4" class="input-field">{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="field-error"><i class="fas fa-info-circle"></i> {{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Foto Produk</label>
                @if($product->image_url)
                <div class="mb-2">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-24 h-24 rounded-lg object-cover border border-gray-700">
                </div>
                @endif
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                       class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-gray-300 focus:outline-none focus:border-gaming-neonBlue file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-600 file:text-white hover:file:bg-purple-700">
                @error('image') <p class="field-error"><i class="fas fa-info-circle"></i> {{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Status</label>
                <select name="status" class="input-field" required>
                    <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status') <p class="field-error"><i class="fas fa-info-circle"></i> {{ $message }}</p> @enderror
            </div>
            <div class="pt-4">
                <button type="submit" class="btn-primary">Update Produk</button>
            </div>
        </div>
    </form>
</div>
@endsection
