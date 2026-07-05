<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | DimzStore.id</title>
    <link rel="icon" href="{{ asset('assets/images/logotoko.png') }}" type="image/png">
    </head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { background: #0a0a0f; color: #e2e8f0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .glass-card { background: rgba(255, 255, 255, 0.04); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.06); border-radius: 12px; }
        .neon-border { border: 1px solid rgba(139, 92, 246, 0.3); }
        .neon-text { color: #a78bfa; }
        .neon-bg { background: linear-gradient(135deg, #7c3aed, #a78bfa); }
        .sidebar-link { transition: all 0.2s; padding: 10px 16px; border-radius: 8px; display: flex; align-items: center; gap: 10px; color: #94a3b8; font-size: 0.875rem; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(139, 92, 246, 0.15); color: #c4b5fd; }
        .sidebar-link i { width: 20px; text-align: center; }
        .btn-primary { background: linear-gradient(135deg, #7c3aed, #6d28d9); color: white; padding: 8px 20px; border-radius: 8px; transition: all 0.2s; }
        .btn-primary:hover { background: linear-gradient(135deg, #6d28d9, #5b21b6); transform: translateY(-1px); }
        .btn-danger { background: linear-gradient(135deg, #dc2626, #b91c1c); color: white; padding: 8px 20px; border-radius: 8px; }
        .btn-success { background: linear-gradient(135deg, #059669, #047857); color: white; padding: 8px 20px; border-radius: 8px; }
        .input-field { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; padding: 10px 14px; color: #e2e8f0; width: 100%; outline: none; transition: all 0.2s; }
        .input-field:focus { border-color: #7c3aed; box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.2); }
        select.input-field { cursor: pointer; }
        select.input-field option { background: #1a1a2e; color: #e2e8f0; }
        .table-header { background: rgba(139, 92, 246, 0.1); color: #c4b5fd; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; }
        .table-row { transition: all 0.2s; border-bottom: 1px solid rgba(255,255,255,0.03); }
        .table-row:hover { background: rgba(139, 92, 246, 0.05); }
        .badge { padding: 4px 12px; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .badge-pending { background: rgba(234, 179, 8, 0.15); color: #fbbf24; }
        .badge-completed { background: rgba(5, 150, 105, 0.15); color: #34d399; }
        .badge-failed { background: rgba(220, 38, 38, 0.15); color: #f87171; }
        .badge-processing { background: rgba(59, 130, 246, 0.15); color: #60a5fa; }
        .stat-card { padding: 20px; border-radius: 12px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.06); }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0a0a0f; }
        ::-webkit-scrollbar-thumb { background: #7c3aed; border-radius: 3px; }
        .pagination { display: flex; gap: 4px; }
        .pagination a, .pagination span { padding: 6px 12px; border-radius: 6px; background: rgba(255,255,255,0.05); color: #94a3b8; font-size: 0.875rem; }
        .pagination a:hover { background: rgba(139, 92, 246, 0.2); color: #c4b5fd; }
        .pagination .active span { background: #7c3aed; color: white; }
        .alert { padding: 14px 18px; border-radius: 12px; display: flex; align-items: center; gap: 12px; font-size: 0.875rem; margin-bottom: 16px; backdrop-filter: blur(8px); }
        .alert-success { background: rgba(5, 150, 105, 0.12); border: 1px solid rgba(5, 150, 105, 0.25); color: #34d399; }
        .alert-error { background: rgba(220, 38, 38, 0.12); border: 1px solid rgba(220, 38, 38, 0.25); color: #f87171; }
        .alert-warning { background: rgba(234, 179, 8, 0.12); border: 1px solid rgba(234, 179, 8, 0.25); color: #fbbf24; }
        .alert-info { background: rgba(59, 130, 246, 0.12); border: 1px solid rgba(59, 130, 246, 0.25); color: #60a5fa; }
        .alert i { font-size: 1rem; width: 20px; text-align: center; flex-shrink: 0; }
        .field-error { display: flex; align-items: center; gap: 4px; margin-top: 4px; font-size: 0.75rem; color: #f87171; }
        .field-error i { font-size: 0.7rem; }
        @media (max-width: 768px) {
            .touch-target { min-height: 44px; }
            .admin-main { padding: 1rem !important; }
            .stat-card { padding: 14px !important; }
            .table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        }
    </style>
    @stack('styles')
</head>
<body x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">
        {{-- Mobile sidebar overlay --}}
        <template x-teleport="body">
            <div x-show="sidebarOpen" x-cloak
                 @click="sidebarOpen = false"
                 class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm md:hidden"
                 x-transition:enter="transition-opacity duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0">
            </div>
        </template>

        {{-- Sidebar --}}
        <aside class="w-64 flex-shrink-0 glass border-r border-white/5 overflow-y-auto"
               :class="{'fixed inset-y-0 left-0 z-50 md:relative': true, 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen, 'md:translate-x-0': true}"
               style="height: 100vh; transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
            <div class="p-5 border-b border-white/5 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg overflow-hidden">
                        <img src="{{ asset('assets/images/logotoko.png') }}"
                            alt="DimzStore Logo"
                            class="w-full h-full object-cover">
                    </div>
                    <div>
                        <div class="font-bold text-white text-lg">DimzStore</div>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="md:hidden p-1.5 rounded-lg hover:bg-white/5 transition-colors">
                    <i class="fa-solid fa-xmark text-lg text-gray-400"></i>
                </button>
            </div>
            <nav class="p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="fas fa-box"></i> Produk
                </a>
                <a href="{{ route('admin.transactions.index') }}" class="sidebar-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i> Pesanan
                </a>
                <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> User
                </a>
                <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                    <i class="fas fa-comment-dots"></i> Testimoni
                </a>
                <hr class="border-white/5 my-4">
                <a href="{{ route('logout') }}" class="sidebar-link text-red-400 hover:text-red-300">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </aside>

        <main class="flex-1 overflow-y-auto" style="height: 100vh;">
            <div class="sticky top-0 z-30 glass border-b border-white/5 px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
                <button @click="sidebarOpen = true" class="md:hidden p-2 rounded-lg hover:bg-white/5 transition-colors">
                    <i class="fa-solid fa-bars text-lg text-gray-400"></i>
                </button>
                <div class="flex-1"></div>
                <div class="relative" x-data="{ open: false, notifications: [], unread: 0 }"
                     x-init="fetch('/admin/notifications').then(r=>r.json()).then(data => { notifications=data.notifications; unread=data.unread; });
                            setInterval(() => { fetch('/admin/notifications').then(r=>r.json()).then(data => { notifications=data.notifications; unread=data.unread; }); }, 15000)">
                    <button @click="open = !open" class="relative p-2 rounded-lg hover:bg-white/5 transition-colors">
                        <i class="fas fa-bell text-lg text-gray-400 hover:text-white"></i>
                        <template x-if="unread > 0">
                            <span class="absolute -top-0.5 -right-0.5 w-5 h-5 rounded-full bg-red-500 text-white text-[10px] font-bold flex items-center justify-center"
                                  x-text="unread > 9 ? '9+' : unread"></span>
                        </template>
                    </button>
                    <div x-show="open" @click.outside="open = false"
                         class="absolute right-0 mt-2 w-80 glass border border-white/10 rounded-xl shadow-2xl overflow-hidden z-50 max-h-96 overflow-y-auto">
                        <div class="p-3 border-b border-white/5 flex items-center justify-between">
                            <span class="text-sm font-semibold text-white">Notifikasi</span>
                            <template x-if="unread > 0">
                                <button @click="fetch('/admin/notifications/read-all', {method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content}}).then(()=>{unread=0;notifications.forEach(n=>n.read_at='now')})"
                                        class="text-xs text-gaming-neonBlue hover:underline">Tandai sudah dibaca</button>
                            </template>
                        </div>
                        <template x-if="notifications.length === 0">
                            <div class="p-6 text-center text-gray-500 text-sm">
                                <i class="fa-solid fa-bell-slash text-2xl mb-2 block"></i>
                                Tidak ada notifikasi
                            </div>
                        </template>
                        <template x-for="n in notifications" :key="n.id">
                            <a :href="n.data.url || '#'"
                               class="flex items-start gap-3 p-3 border-b border-white/5 hover:bg-white/5 transition-colors"
                               :class="{'opacity-50': n.read_at}">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0"
                                     :class="n.data.type === 'joki' ? 'bg-purple-500/20 text-purple-400' : 'bg-cyan-500/20 text-cyan-400'">
                                    <i :class="n.data.type === 'joki' ? 'fas fa-gamepad' : 'fas fa-gem'" class="text-sm"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-white truncate" x-text="n.data.message"></p>
                                    <p class="text-[10px] text-gray-500 mt-0.5" x-text="new Date(n.created_at).toLocaleString('id-ID')"></p>
                                </div>
                                <template x-if="!n.read_at">
                                    <span class="w-2 h-2 rounded-full bg-gaming-neonBlue shrink-0 mt-2"></span>
                                </template>
                            </a>
                        </template>
                    </div>
                </div>
            </div>
            <div class="p-4 sm:p-6 admin-main">
                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
