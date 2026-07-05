@extends('layouts.admin')
@section('title', 'Manajemen User')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-white">Manajemen User</h1>
    <p class="text-gray-400 mt-1">User yang terdaftar</p>
</div>

<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <div class="relative flex-1">
        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
        <input type="text" name="search" placeholder="Cari nama atau email..." value="{{ request('search') }}"
               class="input-field pl-10">
    </div>
    @if(request('search'))
        <a href="{{ route('admin.users.index') }}" class="btn-primary flex items-center gap-2 bg-gray-600 hover:bg-gray-500">
            <i class="fas fa-times"></i> Reset
        </a>
    @endif
</form>

<div class="glass-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="table-header">
                    <th class="text-left p-4">Nama</th>
                    <th class="text-left p-4">Email</th>
                    <th class="text-left p-4">Role</th>
                    <th class="text-left p-4">Status Akun</th>
                    <th class="text-left p-4">Tanggal Registrasi</th>
                    <th class="text-left p-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="table-row">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            @if($user->photo_url)
                                <img src="{{ $user->photo_url }}" alt=""
                                     class="w-9 h-9 rounded-full object-cover border border-gaming-neonBlue/30">
                            @else
                                <div class="w-9 h-9 rounded-full neon-bg flex items-center justify-center text-white font-semibold text-sm">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <div class="text-white font-medium">{{ $user->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="p-4 text-gray-300">{{ $user->email }}</td>
                    <td class="p-4">
                        <span class="badge {{ $user->role == 'admin' ? 'badge-completed' : ($user->role == 'staff' ? 'badge-processing' : 'badge-pending') }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="p-4">
                        <span class="badge {{ $user->status == 'active' ? 'badge-completed' : 'badge-failed' }}">
                            {{ $user->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="p-4 text-gray-400 text-sm">{{ $user->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-4">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.users.show', $user) }}"
                               class="px-3 py-1.5 rounded-lg bg-cyan-500/20 text-cyan-400 hover:bg-cyan-500/30 text-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($user->role !== 'admin')
                            <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST"
                                  onsubmit="return confirm('{{ $user->status == 'active' ? 'Nonaktifkan' : 'Aktifkan' }} akun ini?')">
                                @csrf
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg text-sm {{ $user->status == 'active' ? 'bg-red-500/20 text-red-400 hover:bg-red-500/30' : 'bg-emerald-500/20 text-emerald-400 hover:bg-emerald-500/30' }}">
                                    <i class="fas {{ $user->status == 'active' ? 'fa-ban' : 'fa-check' }}"></i>
                                </button>
                            </form>
                            @if($user->status !== 'active')
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                  onsubmit="return confirm('Yakin hapus akun {{ $user->name }}? Data tidak bisa dikembalikan.')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500/30 text-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-500">
                        <i class="fas fa-users text-4xl mb-3 block"></i>
                        Tidak ada user
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="p-4 border-t border-white/5">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
