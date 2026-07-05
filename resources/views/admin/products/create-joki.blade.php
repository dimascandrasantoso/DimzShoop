@extends('layouts.admin')
@section('title', 'Tambah Tier Joki')
@section('content')
<div class="mb-6">
    <a href="{{ route('admin.products.index', ['category' => 'Jasa Joki']) }}" class="text-gray-400 hover:text-white flex items-center gap-2 mb-4">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <h1 class="text-2xl font-bold text-white">Tambah Tier Joki Baru</h1>
</div>

<div class="glass-card p-6 max-w-lg">
    <form action="{{ route('admin.products.store-joki') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Nama Tier</label>
                <input type="text" name="name" value="{{ old('name') }}" class="input-field" required placeholder="Contoh: Grandmaster">
                @error('name') <p class="field-error"><i class="fas fa-info-circle"></i> {{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}" class="input-field" required min="0">
                @error('price') <p class="field-error"><i class="fas fa-info-circle"></i> {{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Icon Class (FontAwesome)</label>
                <input type="text" name="icon_class" value="{{ old('icon_class') }}"
                       class="input-field" placeholder="fa-solid fa-trophy">
                @error('icon_class') <p class="field-error"><i class="fas fa-info-circle"></i> {{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Logo / Foto Tier</label>
                <input type="file" name="logo" accept="image/jpeg,image/png,image/webp"
                       class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-gray-300 focus:outline-none focus:border-gaming-neonBlue file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-600 file:text-white hover:file:bg-purple-700">
                @error('logo') <p class="field-error"><i class="fas fa-info-circle"></i> {{ $message }}</p> @enderror
            </div>
            <div class="pt-2 flex gap-3">
                <button type="submit" class="btn-primary">Simpan</button>
                <a href="{{ route('admin.products.index', ['category' => 'Jasa Joki']) }}" class="px-5 py-2.5 rounded-xl bg-gray-600 text-white hover:bg-gray-500 text-sm">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection
