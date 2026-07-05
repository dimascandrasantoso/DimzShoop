<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DimzStore.id</title>
    <link rel="icon" href="{{ asset('assets/images/logotoko.png') }}" type="image/png">
    </head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        gaming: {
                            dark: '#0B0F19',
                            card: '#161C2C',
                            neonBlue: '#00F0FF',
                            neonGold: '#FFC700',
                            accent: '#1E293B'
                        }
                    },
                    boxShadow: {
                        'neon-blue': '0 0 15px rgba(0, 240, 255, 0.3)',
                        'neon-gold': '0 0 15px rgba(255, 199, 0, 0.3)',
                        'neon-blue-intense': '0 0 25px rgba(0, 240, 255, 0.6)',
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .glassmorphism {
            background: rgba(22, 28, 44, 0.65);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .glass-nav {
            background: rgba(11, 15, 25, 0.8);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(0, 240, 255, 0.1);
        }
        .text-neon-glow {
            text-shadow: 0 0 10px rgba(0, 240, 255, 0.5);
        }
        .mobile-overlay {
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }
        .slide-right {
            transform: translateX(100%);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .slide-right.open {
            transform: translateX(0);
        }
        @media (max-width: 768px) {
            .touch-target { min-height: 44px; }
            h1 { font-size: 1.75rem !important; line-height: 1.3 !important; }
            .hero-subtitle { font-size: 0.875rem !important; }
            .section-title { font-size: 1.5rem !important; }
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .anim-fade-in { animation: fadeIn 0.4s ease-out; }
    </style>
</head>
<body class="bg-gaming-dark text-gray-100 font-sans overflow-x-hidden selection:bg-gaming-neonBlue selection:text-gaming-dark">

    <div class="absolute top-0 left-1/4 w-96 h-96 bg-gaming-neonBlue/10 rounded-full blur-[120px] -z-10"></div>
    <div class="absolute top-1/3 right-1/4 w-[500px] h-[500px] bg-gaming-neonGold/5 rounded-full blur-[150px] -z-10"></div>
    <div class="absolute bottom-1/4 left-1/3 w-96 h-96 bg-gaming-neonBlue/5 rounded-full blur-[120px] -z-10"></div>

    <nav class="fixed top-0 left-0 right-0 z-50 glass-nav transition-all duration-300"
         x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <a href="/" class="text-xl md:text-2xl font-black tracking-wider text-white">
                        Dimz<span class="text-gaming-neonBlue text-neon-glow">Store</span><span class="text-white">.Id</span>
                    </a>
                    <div class="w-2 h-2 rounded-full bg-gaming-neonGold shadow-neon-gold animate-pulse"></div>
                </div>

                {{-- Desktop Nav --}}
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#beranda" class="text-sm font-medium text-gaming-neonBlue hover:text-white transition-colors">Beranda</a>
                    <a href="#testimoni" class="text-sm font-medium text-gray-400 hover:text-gaming-neonBlue transition-colors">Testimoni</a>
                    <a href="#cara-order" class="text-sm font-medium text-gray-400 hover:text-gaming-neonBlue transition-colors">Cara Order</a>
                    <a href="#kontak" class="text-sm font-medium text-gray-400 hover:text-gaming-neonBlue transition-colors">Kontak</a>
                </div>

                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('user.orders.index') }}"
                       class="px-4 py-2 rounded-lg bg-purple-500/20 text-purple-400 hover:bg-purple-500/30 text-sm font-medium transition-all">
                        <i class="fa-solid fa-receipt"></i> Pesanan Saya
                    </a>

                    {{-- Profile Dropdown --}}
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open"
                            class="flex items-center gap-2 px-4 py-2 rounded-lg bg-gaming-accent/50 text-gray-300 hover:text-white hover:bg-gaming-accent text-sm font-medium transition-all border border-gray-700/50">
                            @if(Auth::user()->photo_url)
                                <img src="{{ Auth::user()->photo_url }}" alt="" class="w-7 h-7 rounded-full object-cover border border-gaming-neonBlue/40">
                            @else
                                <i class="fa-solid fa-user-circle text-lg"></i>
                            @endif
                            <span class="max-w-[100px] truncate">{{ Auth::user()->name }}</span>
                            <i class="fa-solid fa-chevron-down text-xs" :class="{'rotate-180': open}"></i>
                        </button>
                        <div x-show="open" x-cloak
                            class="absolute right-0 mt-2 w-56 glassmorphism rounded-xl border border-gray-700/80 shadow-2xl overflow-hidden z-50">
                            <div class="px-4 py-3 border-b border-gray-700/50">
                                <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-400 truncate">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}"
                                class="flex items-center gap-3 px-4 py-3 text-sm text-gray-300 hover:text-white hover:bg-gaming-accent/50 transition-colors">
                                <i class="fa-solid fa-user-edit text-gaming-neonBlue w-4"></i> Edit Profile
                            </a>
                            <a href="{{ route('logout') }}"
                                class="flex items-center gap-3 px-4 py-3 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-colors border-t border-gray-700/50">
                                <i class="fa-solid fa-sign-out-alt w-4"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Hamburger Button (Mobile) --}}
                <button @click="mobileOpen = true" class="md:hidden p-2 rounded-lg hover:bg-white/5 transition-colors">
                    <i class="fa-solid fa-bars text-xl text-gray-300"></i>
                </button>
            </div>
        </div>

        {{-- Mobile Overlay --}}
        <template x-teleport="body">
            <div x-show="mobileOpen" x-cloak
                 @click="mobileOpen = false"
                 class="fixed inset-0 z-50 mobile-overlay md:hidden"
                 x-transition:enter="transition-opacity duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0">
            </div>
        </template>

        {{-- Mobile Menu Panel --}}
        <template x-teleport="body">
            <div x-show="mobileOpen" x-cloak
                 @click.away="mobileOpen = false"
                 class="fixed top-0 right-0 z-[60] h-full w-72 bg-gaming-dark/95 backdrop-blur-xl border-l border-gaming-accent/60 shadow-2xl md:hidden slide-right"
                 :class="{ 'open': mobileOpen }"
                 x-transition:enter="transition-transform duration-300 ease-out"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition-transform duration-200 ease-in"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full">
                <div class="flex items-center justify-between p-4 border-b border-gray-700/50">
                    <span class="text-lg font-bold text-white">Menu</span>
                    <button @click="mobileOpen = false" class="p-2 rounded-lg hover:bg-white/5 transition-colors">
                        <i class="fa-solid fa-xmark text-xl text-gray-400"></i>
                    </button>
                </div>
                <div class="p-4 space-y-1 overflow-y-auto max-h-[calc(100vh-80px)]">
                    <a href="#beranda" @click="mobileOpen = false"
                       class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-sm font-medium text-gray-300 hover:text-white hover:bg-gaming-accent/50 transition-all touch-target">
                        <i class="fa-solid fa-house text-gaming-neonBlue w-5"></i> Beranda
                    </a>
                    <a href="#testimoni" @click="mobileOpen = false"
                       class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-sm font-medium text-gray-300 hover:text-white hover:bg-gaming-accent/50 transition-all touch-target">
                        <i class="fa-solid fa-comment-dots text-gaming-neonGold w-5"></i> Testimoni
                    </a>
                    <a href="#cara-order" @click="mobileOpen = false"
                       class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-sm font-medium text-gray-300 hover:text-white hover:bg-gaming-accent/50 transition-all touch-target">
                        <i class="fa-solid fa-circle-info text-gaming-neonBlue w-5"></i> Cara Order
                    </a>
                    <a href="#kontak" @click="mobileOpen = false"
                       class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-sm font-medium text-gray-300 hover:text-white hover:bg-gaming-accent/50 transition-all touch-target">
                        <i class="fa-solid fa-envelope text-gaming-neonGold w-5"></i> Kontak
                    </a>
                    <hr class="border-gray-700/50 my-3">
                    <a href="{{ route('user.orders.index') }}" @click="mobileOpen = false"
                       class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-sm font-medium text-gray-300 hover:text-white hover:bg-purple-500/20 transition-all touch-target">
                        <i class="fa-solid fa-receipt text-purple-400 w-5"></i> Pesanan Saya
                    </a>
                    <a href="{{ route('profile.edit') }}" @click="mobileOpen = false"
                       class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-sm font-medium text-gray-300 hover:text-white hover:bg-gaming-accent/50 transition-all touch-target">
                        <i class="fa-solid fa-user-edit text-gaming-neonBlue w-5"></i> Edit Profile
                    </a>
                    <hr class="border-gray-700/50 my-3">
                    <a href="{{ route('logout') }}"
                       class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-sm font-medium text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-all touch-target">
                        <i class="fa-solid fa-sign-out-alt w-5"></i> Logout
                    </a>
                </div>
            </div>
        </template>
    </nav>

    <section id="beranda" class="pt-28 pb-16 md:pt-44 md:pb-32 px-4 sm:px-6 max-w-7xl mx-auto grid md:grid-cols-2 gap-8 md:gap-12 items-center">
        <div class="space-y-5 md:space-y-6 text-center md:text-left">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-gaming-neonBlue/10 border border-gaming-neonBlue/30 text-gaming-neonBlue text-[10px] md:text-xs font-semibold uppercase tracking-widest mx-auto md:mx-0">
                <i class="fa-solid fa-bolt text-gaming-neonGold"></i> Layanan Instan 24 Jam
            </div>
            <h1 class="text-[1.75rem] sm:text-4xl lg:text-6xl font-extrabold text-white leading-tight">
                Jasa Joki & Top Up <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-gaming-neonBlue via-blue-500 to-gaming-neonGold text-neon-glow">
                    Mobile Legends
                </span> <br>
                Terpercaya.
            </h1>
            <p class="text-gray-400 text-sm sm:text-lg max-w-lg mx-auto md:mx-0 font-light leading-relaxed">
                Butuh top up diamond atau joki rank? Semua bisa diproses cepat, aman, dan Terpercaya.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center md:justify-start pt-2 md:pt-4">
                <a href="{{ route('topup.dashboard') }}"  class="touch-target px-6 sm:px-8 py-3.5 sm:py-4 rounded-xl bg-gradient-to-r from-gaming-neonBlue to-blue-600 text-gaming-dark font-bold shadow-neon-blue hover:shadow-neon-blue-intense active:scale-95 hover:scale-105 transition-all duration-300 text-center text-sm sm:text-base">
                    Top Up Sekarang <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
                <a href="{{ route('joki.page') }}" class="touch-target px-6 sm:px-8 py-3.5 sm:py-4 rounded-xl bg-gaming-card border border-gray-700 font-semibold text-gray-300 hover:text-white hover:border-gaming-neonGold hover:shadow-neon-gold transition-all duration-300 text-center text-sm sm:text-base">
                    Lihat Harga Joki
                </a>
            </div>
        </div>
        <div class="relative flex justify-center items-center">
            <div class="absolute w-56 h-56 sm:w-72 sm:h-72 md:w-96 md:h-96 bg-gaming-neonBlue/20 rounded-full blur-3xl -z-10"></div>
                <img src="{{ asset('assets/images/icon.png') }}"
                    alt="Diamond MLBB"
                    class="max-w-full h-auto object-contain w-[280px] sm:w-[400px] md:w-[500px]">
        </div>
    </section>

    <section class="py-12 md:py-16 bg-gaming-card/40 border-y border-gaming-accent/50 px-4 sm:px-6">
        <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <div class="glassmorphism p-6 rounded-2xl flex items-start gap-4 hover:border-gaming-neonBlue/40 transition-all duration-300">
                <div class="p-3 rounded-xl bg-gaming-neonBlue/10 text-gaming-neonBlue shadow-neon-blue"><i class="fa-solid fa-bolt text-2xl"></i></div>
                <div>
                    <h3 class="text-lg font-bold text-white mb-1">Proses Cepat</h3>
                    <p class="text-xs text-gray-400 leading-relaxed">Pesanan diproses instan otomatis hanya dalam hitungan menit setelah pembayaran.</p>
                </div>
            </div>
            <div class="glassmorphism p-6 rounded-2xl flex items-start gap-4 hover:border-gaming-neonGold/40 transition-all duration-300">
                <div class="p-3 rounded-xl bg-gaming-neonGold/10 text-gaming-neonGold shadow-neon-gold"><i class="fa-solid fa-user-shield text-2xl"></i></div>
                <div>
                    <h3 class="text-lg font-bold text-white mb-1">Akun Aman</h3>
                    <p class="text-xs text-gray-400 leading-relaxed">Keamanan data akun terlindungi penuh, jaminan privasi terjaga rapi tanpa bocor.</p>
                </div>
            </div>
            <div class="glassmorphism p-6 rounded-2xl flex items-start gap-4 hover:border-gaming-neonBlue/40 transition-all duration-300">
                <div class="p-3 rounded-xl bg-gaming-neonBlue/10 text-gaming-neonBlue shadow-neon-blue"><i class="fa-solid fa-tags text-2xl"></i></div>
                <div>
                    <h3 class="text-lg font-bold text-white mb-1">Harga Terjangkau</h3>
                    <p class="text-xs text-gray-400 leading-relaxed">Kami menawarkan harga kompetitif dengan diskon spesial setiap harinya.</p>
                </div>
            </div>
            <div class="glassmorphism p-6 rounded-2xl flex items-start gap-4 hover:border-gaming-neonGold/40 transition-all duration-300">
                <div class="p-3 rounded-xl bg-gaming-neonGold/10 text-gaming-neonGold shadow-neon-gold"><i class="fa-solid fa-headset text-2xl"></i></div>
                <div>
                    <h3 class="text-lg font-bold text-white mb-1">Support 24/7</h3>
                    <p class="text-xs text-gray-400 leading-relaxed">Tim customer support siap membantu kamu kapanpun melalui WhatsApp Live Chat.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="testimoni" class="py-16 md:py-24 px-4 sm:px-6 max-w-7xl mx-auto">
        @if(session('success-testimonial'))
            <div class="mb-6 p-3 sm:p-4 rounded-xl bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 text-xs sm:text-sm flex items-center gap-3">
                <i class="fa-solid fa-check-circle"></i> {{ session('success-testimonial') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-3 sm:p-4 rounded-xl bg-red-500/20 border border-red-500/30 text-red-400 text-xs sm:text-sm flex items-center gap-3">
                <i class="fa-solid fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-16 space-y-3">
            <h2 class="section-title text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                Review & <span class="text-gaming-neonBlue">Testimoni</span> Pelanggan
            </h2>
            <div class="w-16 sm:w-20 h-1 bg-gradient-to-r from-gaming-neonBlue to-gaming-neonGold mx-auto rounded-full"></div>
            <p class="text-xs sm:text-sm text-gray-400 px-2">Kepuasan pelanggan adalah prioritas kami. Berikut feedback dari para penakluk Land of Dawn.</p>
        </div>

        <div id="container-testimoni" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6"></div>

        <div id="testimonial-loader" class="text-center py-8">
            <i class="fas fa-spinner fa-spin text-gaming-neonBlue text-xl"></i>
        </div>

        <div class="mt-8 glassmorphism p-5 sm:p-8 rounded-2xl sm:rounded-3xl border border-gray-800/80">
            <h3 class="text-base sm:text-lg font-bold text-white mb-5 sm:mb-6 flex items-center gap-2">
                <i class="fa-solid fa-envelope text-gaming-neonBlue"></i> Kirim Testimoni
            </h3>

            @php
                $hasOrders = Auth::user()->jokiOrders()->exists() || Auth::user()->topupOrders()->exists();
            @endphp
            @if($hasOrders)
                <form action="{{ route('testimonials.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-[10px] sm:text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama</label>
                            <input type="text" name="name" placeholder="Nama Anda" required
                                class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3.5 text-sm text-white focus:outline-none focus:border-gaming-neonBlue transition-colors placeholder:text-gray-500">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] sm:text-xs font-semibold text-gray-400 uppercase tracking-wider">Layanan yang dipesan</label>
                            <input type="text" name="service" placeholder="Contoh: Joki Dari Tier epic ke Mythic" required
                                class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3.5 text-sm text-white focus:outline-none focus:border-gaming-neonBlue transition-colors placeholder:text-gray-500">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-[10px] sm:text-xs font-semibold text-gray-400 uppercase tracking-wider">Rating</label>
                            <select name="rating" required
                                class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3.5 text-sm text-white focus:outline-none focus:border-gaming-neonBlue transition-colors">
                                <option value="5">⭐⭐⭐⭐⭐ (5 Bintang)</option>
                                <option value="4">⭐⭐⭐⭐ (4 Bintang)</option>
                                <option value="3">⭐⭐⭐ (3 Bintang)</option>
                                <option value="2">⭐⭐ (2 Bintang)</option>
                                <option value="1">⭐ (1 Bintang)</option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[10px] sm:text-xs font-semibold text-gray-400 uppercase tracking-wider">Keterangan</label>
                            <textarea name="message" rows="4" placeholder="Tulis pengalaman Anda..." required
                                class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3.5 text-sm text-white focus:outline-none focus:border-gaming-neonBlue transition-colors placeholder:text-gray-500 resize-none"></textarea>
                        </div>
                    </div>
                    <button type="submit"
                        class="touch-target w-full py-3.5 sm:py-4 rounded-xl bg-gaming-accent text-gray-400 font-bold text-sm hover:bg-gaming-neonBlue hover:text-gaming-dark hover:shadow-neon-blue active:scale-[0.98] transition-all duration-300 uppercase tracking-widest">
                        <i class="fa-solid fa-paper-plane mr-2"></i> Kirim Testimoni
                    </button>
                </form>
            @else
                <div class="text-center py-6">
                    <i class="fa-solid fa-shopping-bag text-3xl text-gray-600 mb-3 block"></i>
                    <p class="text-gray-400 text-sm">Anda harus melakukan pemesanan terlebih dahulu sebelum dapat mengirim testimoni.</p>
                    <a href="{{ route('joki.page') }}" class="touch-target inline-flex items-center justify-center mt-4 px-6 py-3 rounded-xl bg-gaming-neonBlue text-gaming-dark font-bold text-sm hover:shadow-neon-blue active:scale-95 transition-all">Pesan Sekarang</a>
                </div>
            @endif
        </div>
    </section>

    <section id="cara-order" class="py-16 md:py-24 px-4 sm:px-6 bg-gaming-card/40 border-t border-gaming-accent/60">
        <div class="max-w-7xl mx-auto">
            <div class="text-center max-w-2xl mx-auto mb-10 md:mb-16 space-y-3">
                <h2 class="section-title text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                    Cara Mudah <span class="text-gaming-neonGold">Pemesanan</span>
                </h2>
                <div class="w-16 sm:w-20 h-1 bg-gradient-to-r from-gaming-neonGold to-gaming-neonBlue mx-auto rounded-full"></div>
                <p class="text-xs sm:text-sm text-gray-400">Hanya butuh 4 langkah mudah untuk mengaktifkan orderan kamu di sistem premium kami.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8 relative">
                <div class="glassmorphism p-6 rounded-2xl relative group hover:border-gaming-neonBlue/40 transition-all duration-300">
                    <div class="absolute -top-5 left-6 w-10 h-10 rounded-xl bg-gaming-neonBlue text-gaming-dark flex items-center justify-center font-black shadow-neon-blue text-sm">01</div>
                    <div class="pt-4 space-y-2">
                        <i class="fa-solid fa-gamepad text-3xl text-gray-500 group-hover:text-gaming-neonBlue transition-colors mb-2"></i>
                        <h4 class="text-base font-bold text-white">Pilih Layanan</h4>
                        <p class="text-xs text-gray-400 leading-relaxed">Tentukan jenis layanan yang kamu butuhkan, paket Joki Rank atau Topup Diamond.</p>
                    </div>
                </div>
                <div class="glassmorphism p-6 rounded-2xl relative group hover:border-gaming-neonBlue/40 transition-all duration-300">
                    <div class="absolute -top-5 left-6 w-10 h-10 rounded-xl bg-gaming-neonBlue text-gaming-dark flex items-center justify-center font-black shadow-neon-blue text-sm">02</div>
                    <div class="pt-4 space-y-2">
                        <i class="fa-solid fa-id-card text-3xl text-gray-500 group-hover:text-gaming-neonBlue transition-colors mb-2"></i>
                        <h4 class="text-base font-bold text-white">Isi Data Akun / ID</h4>
                        <p class="text-xs text-gray-400 leading-relaxed">Masukkan User ID beserta Zone ID kamu untuk top up, atau detail akun ML untuk layanan joki.</p>
                    </div>
                </div>
                <div class="glassmorphism p-6 rounded-2xl relative group hover:border-gaming-neonBlue/40 transition-all duration-300">
                    <div class="absolute -top-5 left-6 w-10 h-10 rounded-xl bg-gaming-neonBlue text-gaming-dark flex items-center justify-center font-black shadow-neon-blue text-sm">03</div>
                    <div class="pt-4 space-y-2">
                        <i class="fa-solid fa-credit-card text-3xl text-gray-500 group-hover:text-gaming-neonBlue transition-colors mb-2"></i>
                        <h4 class="text-base font-bold text-white">Selesaikan Pembayaran</h4>
                        <p class="text-xs text-gray-400 leading-relaxed">Pilih metode pembayaran yang tersedia untuk menyelesaikan transaksi dengan cepat, aman, dan praktis.</p>
                    </div>
                </div>
                <div class="glassmorphism p-6 rounded-2xl relative group hover:border-gaming-neonGold/40 transition-all duration-300">
                    <div class="absolute -top-5 left-6 w-10 h-10 rounded-xl bg-gaming-neonGold text-gaming-dark flex items-center justify-center font-black shadow-neon-gold text-sm">04</div>
                    <div class="pt-4 space-y-2">
                        <i class="fa-solid fa-circle-check text-3xl text-gray-500 group-hover:text-gaming-neonGold transition-colors mb-2"></i>
                        <h4 class="text-base font-bold text-white">Pesan Diproses</h4>
                        <p class="text-xs text-gray-400 leading-relaxed">Pesanan Anda akan diproses secara otomatis setelah pembayaran berhasil diverifikasi. Nikmati layanan yang cepat, aman, dan terpercaya.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION KONTAK -->
    <section id="kontak" class="py-16 md:py-24 px-4 sm:px-6 max-w-7xl mx-auto grid md:grid-cols-5 gap-8 md:gap-12 items-start">
        <div class="md:col-span-2 space-y-6">
            <div class="space-y-3">
                <h2 class="section-title text-2xl sm:text-3xl font-extrabold text-white">Hubungi Kontak Kami</h2>
                <div class="w-12 h-1 bg-gaming-neonBlue rounded-full"></div>
                <p class="text-xs text-gray-400 leading-relaxed">Punya pertanyaan khusus atau ingin mendapatkan penawaran custom? Hubungi sosial media resmi kami.</p>
            </div>

            <a href="https://wa.me/6281216069789" target="_blank" class="touch-target flex items-center justify-between p-4 sm:p-5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-2xl transition-all duration-300 font-bold text-sm shadow-[0_0_20px_rgba(5,150,105,0.3)] active:scale-[0.98] hover:scale-[1.02]">
                <div class="flex items-center gap-3">
                    <i class="fa-brands fa-whatsapp text-xl sm:text-2xl"></i>
                    <div>
                        <p class="text-[10px] uppercase font-normal text-emerald-100">Hubungi Fast Response</p>
                        <p class="text-sm sm:text-base font-bold">WhatsApp Admin Official</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-lg"></i>
            </a>

            <div class="space-y-2">
                <p class="text-xs uppercase text-gray-400 font-semibold tracking-wider">Ikuti Sosial Media Kami</p>
                <div class="flex gap-3">
                    <a href="https://www.instagram.com/dimzjoki_id?igsh=MTYwZ3QyYXRvM3pmcQ%3D%3D&utm_source=qr" class="w-10 h-10 rounded-xl bg-gaming-card border border-gray-800 text-gray-400 hover:text-pink-500 hover:border-pink-500/40 flex items-center justify-center transition-all"><i class="fa-brands fa-instagram text-lg"></i></a>
                </div>
            </div>
        </div>

    </section>

    <!-- FOOTER -->
    <footer class="bg-gaming-dark border-t border-gaming-accent/80 pt-12 md:pt-16 pb-8 px-4 sm:px-6">
        <div class="max-w-7xl mx-auto grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-8 md:gap-10 mb-10 md:mb-12">
            <div class="col-span-2 sm:col-span-2 md:col-span-1 space-y-4">
                <span class="text-xl md:text-2xl font-black tracking-wider text-white">DIMMZ<span class="text-gaming-neonBlue">STORE</span><span class="text-white">.Id</span></span>
                <p class="text-xs text-gray-400 leading-relaxed max-w-xs">Penyedia Jasa Joki Tercepat dan platform Top Up Diamond Mobile Legends teraman di Indonesia.</p>
            </div>
            <div class="space-y-3">
                <h4 class="text-[10px] sm:text-xs uppercase font-bold text-white tracking-widest">Layanan</h4>
                <ul class="space-y-2 text-xs text-gray-400">
                    <li><a href="#joki" class="hover:text-gaming-neonBlue transition-colors block py-1">Joki Rank Epic - Mythic</a></li>
                    <li><a href="#diamond" class="hover:text-gaming-neonBlue transition-colors block py-1">Top Up Diamond Termurah</a></li>
                </ul>
            </div>
            <div class="space-y-3">
                <h4 class="text-[10px] sm:text-xs uppercase font-bold text-white tracking-widest">Bantuan</h4>
                <ul class="space-y-2 text-xs text-gray-400">
                    <li><a href="#cara-order" class="hover:text-gaming-neonBlue transition-colors block py-1">Panduan Cara Order</a></li>
                    <li><a href="#kontak" class="hover:text-gaming-neonBlue transition-colors block py-1">Kontak Pengaduan</a></li>
                </ul>
            </div>
            <div class="col-span-2 sm:col-span-2 md:col-span-1 space-y-3">
                <h4 class="text-[10px] sm:text-xs uppercase font-bold text-white tracking-widest">Metode Pembayaran</h4>
                <div class="flex flex-wrap gap-2 pt-1 opacity-50">
                    <span class="px-3 py-1.5 rounded bg-white text-[10px] text-black font-extrabold">QRIS</span>
                    <span class="px-3 py-1.5 rounded bg-blue-600 text-[10px] text-white font-extrabold">DANA</span>
                    <span class="px-3 py-1.5 rounded bg-blue-600 text-[10px] text-white font-extrabold">BRI</span>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto pt-6 md:pt-8 border-t border-gray-800/60 text-center text-[10px] sm:text-[11px] text-gray-500">
            <p>&copy; 2026 <span class="text-gray-400 font-semibold">Dimmz Store Official</span>. All rights reserved.</p>
        </div>
    </footer>

    <script>
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) { nav.classList.add('shadow-lg', 'bg-gaming-dark/95'); }
            else { nav.classList.remove('shadow-lg', 'bg-gaming-dark/95'); }
        });

        // LOAD TESTIMONI DARI DATABASE VIA API
        window.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('container-testimoni');
            const loader = document.getElementById('testimonial-loader');
            if (!container) return;

            fetch('/testimonials/data')
                .then(res => res.json())
                .then(testimonials => {
                    if (loader) loader.style.display = 'none';
                    testimonials.forEach(data => {
                        let bintangHtml = '';
                        for (let i = 0; i < data.rating; i++) {
                            bintangHtml += '<i class="fa-solid fa-star"></i>';
                        }

                        const card = document.createElement('div');
                        card.className = "glassmorphism p-4 sm:p-6 rounded-2xl relative flex flex-col justify-between border border-gaming-neonBlue/30 anim-fade-in";
                        let replyHtml = '';
                        if (data.reply) {
                            replyHtml = `
                                <div class="mt-4 pt-4 border-t border-gray-800/60">
                                    <div class="flex gap-3">
                                        <div class="w-8 h-8 rounded-full bg-gaming-neonBlue/20 flex items-center justify-center text-gaming-neonBlue text-xs shrink-0">
                                            <i class="fa-solid fa-reply"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-[10px] font-semibold text-gaming-neonBlue uppercase tracking-wider">Admin DimzShop</p>
                                            <p class="text-xs text-gray-400 leading-relaxed mt-1">${data.reply}</p>
                                        </div>
                                    </div>
                                </div>
                            `;
                        }

                        card.innerHTML = `
                            <i class="fa-solid fa-quote-right text-4xl text-gaming-accent absolute top-6 right-6 -z-10"></i>
                            <div class="space-y-3">
                                <div class="flex gap-1 text-gaming-neonGold text-xs">${bintangHtml}</div>
                                <p class="text-xs text-gray-300 italic leading-relaxed">"${data.message}"</p>
                            </div>
                            ${replyHtml}
                            <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-800">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-gaming-neonBlue to-purple-600 flex items-center justify-center font-bold text-sm text-white">${data.name.charAt(0).toUpperCase()}</div>
                                <div>
                                    <h5 class="text-sm font-bold text-white">${data.name}</h5>
                                    <p class="text-[10px] text-gray-400 font-medium">${data.service}</p>
                                </div>
                            </div>
                        `;
                        container.appendChild(card);
                    });
                })
                .catch(err => {
                    if (loader) loader.style.display = 'none';
                    container.innerHTML = '<div class="col-span-full text-center text-gray-500 py-8">Gagal memuat testimoni.</div>';
                });
        });
    </script>