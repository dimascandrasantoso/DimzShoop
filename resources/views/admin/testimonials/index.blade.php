@extends('layouts.admin')
@section('title', 'Manajemen Testimoni')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-white">Manajemen Testimoni</h1>  
</div>

<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <div class="relative flex-1">
        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"></i>
        <input type="text" name="search" placeholder="Cari nama atau pesan..." value="{{ request('search') }}"
               class="input-field pl-10">
    </div>
    @if(request('search'))
        <a href="{{ route('admin.testimonials.index') }}" class="btn-primary flex items-center gap-2 bg-gray-600 hover:bg-gray-500">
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
                    <th class="text-left p-4">Layanan</th>
                    <th class="text-left p-4">Rating</th>
                    <th class="text-left p-4">Pesan</th>
                    <th class="text-left p-4">Status</th>
                    <th class="text-left p-4">Tanggal</th>
                    <th class="text-left p-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonials as $testimonial)
                <tr class="table-row">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full neon-bg flex items-center justify-center text-white font-semibold text-sm">
                                {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                            </div>
                            <div class="text-white font-medium text-sm">{{ $testimonial->name }}</div>
                        </div>
                    </td>
                    <td class="p-4 text-gray-300 text-sm">{{ $testimonial->service }}</td>
                    <td class="p-4">
                        <span class="text-gaming-neonGold text-xs">
                            @for($i = 0; $i < $testimonial->rating; $i++)
                                <i class="fa-solid fa-star"></i>
                            @endfor
                        </span>
                    </td>
                    <td class="p-4 text-gray-400 text-sm max-w-xs truncate">{{ $testimonial->message }}</td>
                    <td class="p-4">
                        @if($testimonial->is_approved)
                            <span class="badge badge-completed">Ditampilkan</span>
                        @else
                            <span class="badge badge-pending">Menunggu</span>
                        @endif
                        @if($testimonial->reply)
                            <span class="badge badge-completed ml-1 text-[10px]"><i class="fas fa-reply"></i> Dibalas</span>
                        @endif
                    </td>
                    <td class="p-4 text-gray-400 text-sm">{{ $testimonial->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-4">
                        <div class="flex gap-2">
                            <button onclick="openReplyModal({{ $testimonial->id }}, '{{ addslashes($testimonial->reply ?? '') }}')"
                                    class="px-3 py-1.5 rounded-lg bg-blue-500/20 text-blue-400 hover:bg-blue-500/30 text-sm">
                                <i class="fas fa-reply"></i> {{ $testimonial->reply ? 'Edit' : 'Balas' }}
                            </button>
                            <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST"
                                  onsubmit="return confirm('Yakin hapus testimoni dari {{ $testimonial->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500/30 text-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-gray-500">
                        <i class="fas fa-comment-dots text-4xl mb-3 block"></i>
                        Belum ada testimoni
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($testimonials->hasPages())
    <div class="p-4 border-t border-white/5">
        {{ $testimonials->links() }}
    </div>
    @endif
</div>
<div id="replyModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60">
    <div class="glass-card p-6 w-full max-w-lg mx-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-white">Balas Testimoni</h3>
            <button onclick="closeReplyModal()" class="text-gray-400 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="replyForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-300 mb-2">Pesan Balasan</label>
                <textarea name="reply" id="replyInput" rows="5" class="input-field" placeholder="Tulis balasan untuk testimoni ini..." required></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeReplyModal()" class="px-4 py-2 rounded-lg bg-gray-600 text-white">Batal</button>
                <button type="submit" class="btn-primary">Kirim Balasan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openReplyModal(id, reply) {
    document.getElementById('replyForm').action = '/admin/testimonials/' + id + '/reply';
    document.getElementById('replyInput').value = reply;
    document.getElementById('replyModal').classList.remove('hidden');
}

function closeReplyModal() {
    document.getElementById('replyModal').classList.add('hidden');
}
</script>
@endpush
@endsection