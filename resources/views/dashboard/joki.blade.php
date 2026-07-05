<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>DimzStore.id | Joki MLBB</title>
    <link rel="icon" href="{{ asset('assets/images/logotoko.png') }}" type="image/png">
    </head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
                    colors: {
                        gaming: { dark: '#0B0F19', card: '#161C2C', neonBlue: '#00F0FF', neonGold: '#FFC700', accent: '#1E293B' }
                    }
                }
            }
        }
    </script>
    <style>
        .glassmorphism {
            background: rgba(22, 28, 44, 0.65);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="bg-gaming-dark text-gray-100 font-sans min-h-screen pb-20">

    <div class="border-b border-gaming-accent bg-gaming-card/50 px-6 py-4 flex items-center justify-between sticky top-0 z-50 backdrop-blur-md">
        <div class="flex items-center gap-3">
            <a href="/" class="text-gray-400 hover:text-gaming-neonBlue transition-colors"><i class="fa-solid fa-arrow-left text-lg"></i></a>
            <img src="{{ asset('assets/images/imortal.png') }}" alt="Diamond" class="w-10 h-10 object-contain">
            <h1 class="text-lg font-bold tracking-wide">Form Order <span class="text-gaming-neonBlue">Jasa Joki</span></h1>
        </div>
        <span class="text-xs font-semibold px-3 py-1 rounded-full bg-gaming-neonBlue/10 text-gaming-neonBlue border border-gaming-neonBlue/20">Sistem Otomatis</span>
    </div>

    <div class="max-w-6xl mx-auto px-4 pt-10 space-y-12">
        
        @if ($errors->any())
            <div class="alert alert-error">
                <div class="flex-1">
                    <p class="font-semibold text-sm"><i class="fas fa-exclamation-circle mr-2"></i> Gagal Order! Silakan periksa kembali data Anda:</p>
                    <ul class="mt-2 space-y-1 text-xs text-red-300 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
        
        <section class="space-y-6">
            <div class="text-center md:text-left space-y-1">
                <h2 class="text-xl font-extrabold text-white tracking-wide flex items-center justify-center md:justify-start gap-2">
                    <i class="fa-solid fa-tags text-gaming-neonBlue"></i> Price List Joki (Per Bintang)
                </h2>
                <p class="text-xs text-gray-400">Tarif joki real-time berdasarkan tingkatan rank saat ini.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @forelse($jokiProducts as $p)
                <div class="glassmorphism p-4 rounded-2xl border border-gray-800/60 flex items-center justify-between group hover:border-gaming-neonBlue/30 transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gaming-dark/80 flex items-center justify-center border border-gray-700/50 overflow-hidden">
                            @if($p->logo)
                                <img src="{{ $p->logo_url }}" alt="{{ $p->name }}" class="w-full h-full object-cover">
                            @else
                                <i class="{{ $p->icon_class ?? 'fa-solid fa-trophy' }} text-gaming-neonBlue text-sm"></i>
                            @endif
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-white">{{ $p->name }}</h4>
                            <p class="text-[9px] text-gray-500 font-medium">Estimasi Proses Cepat</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-xs font-black text-gaming-neonGold block">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                        <span class="text-[9px] text-gray-500 font-medium">/ Bintang</span>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-8 text-gray-500">
                    <i class="fa-solid fa-trophy text-2xl mb-2 block"></i>
                    Belum ada paket joki tersedia
                </div>
                @endforelse
            </div>
        </section>

        <hr class="border-gaming-accent/40">

        <form id="form-joki" action="{{ route('joki.order') }}" method="POST">
            @csrf
            
            <input type="hidden" name="total_price" id="hidden-total-price" value="0">

            <div class="grid md:grid-cols-3 gap-8 items-start">
                <div class="md:col-span-2 space-y-6">
                    
                    <div class="glassmorphism p-6 rounded-2xl space-y-4">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-gaming-neonBlue flex items-center gap-2">
                            <span class="w-6 h-6 rounded-md bg-gaming-neonBlue/20 text-gaming-neonBlue flex items-center justify-center text-xs">1</span>
                            Lengkapi Data Akun MLBB
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-xs font-medium text-gray-400">Email / No. HP Akun MLBB</label>
                                <input type="text" name="email_moonton" placeholder="Masukkan email/no hp" class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue placeholder:text-gray-600" required>
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-xs font-medium text-gray-400">Password Akun MLBB</label>
                                <input type="password" name="password_moonton" placeholder="Masukkan password" class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue placeholder:text-gray-600" required>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-xs font-medium text-gray-400">Login Via</label>
                                <select name="login_via" class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue text-gray-300">
                                    <option value="Google">Google</option>
                                    <option value="Moonton">Moonton</option>
                                    <option value="TikTok">TikTok</option>
                                    <option value="Facebook">Facebook</option>
                                </select>
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-xs font-medium text-gray-400">Nickname</label>
                                <input type="text" name="nickname" placeholder="Contoh: Sanzz" class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue placeholder:text-gray-600">
                            </div>
                            <div class="space-y-1.5">
                            <label class="text-xs font-medium text-gray-400"> Request Hero</label>
                            <!-- TAMBAHKAN id="request-hero" -->
                            <input type="text" id="request-hero" name="request_hero" placeholder="Contoh: Claude, lesley, layla" class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue placeholder:text-gray-600" required>
                            
                            <!-- TAMBAHKAN PESAN ERROR BERWARNA MERAH (DISPPLAY HIDDEN/NONE DEFAULT) -->
                            <p class="text-[10px] text-gray-400">Minimal Request 3 Hero Bebas Role</p>
                            </div>
                        </div>
                    </div>

                    <div class="glassmorphism p-6 rounded-2xl space-y-6">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-gaming-neonBlue flex items-center gap-2">
                            <span class="w-6 h-6 rounded-md bg-gaming-neonBlue/20 text-gaming-neonBlue flex items-center justify-center text-xs">2</span>
                            Tentukan Paket Rank Target
                        </h3>
                        
                        <div class="bg-gaming-dark/40 border border-gray-800 p-4 rounded-xl space-y-4">
                            <span class="text-xs font-bold text-gaming-neonGold tracking-wider uppercase block">Awal Mulai:</span>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="space-y-1.5">
                                    <label class="text-[11px] font-medium text-gray-400">Dari Rank</label>
                                    <select id="from-rank" name="from_rank" class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-3 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue text-gray-300">
                                        <option value="Grandmaster">Grandmaster</option>
                                        <option value="Epic">Epic</option>
                                        <option value="Legend">Legend</option>
                                        <option value="Mythic">Mythic (1-24★)</option>
                                        <option value="Mythic Honor">Mythic Honor (25-49★)</option>
                                        <option value="Mythical Glory">Mythical Glory (50-99★)</option>
                                        <option value="Mythical Immortal">Mythical Immortal (100+★)</option>
                                    </select>
                                </div>
                                <div class="space-y-1.5" id="from-tier-wrapper">
                                    <label class="text-[11px] font-medium text-gray-400">Tier Tingkatan</label>
                                    <select id="from-tier" name="from_tier" class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-3 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue text-gray-300">
                                        <option value="5">V (Terendah)</option>
                                        <option value="4">IV</option>
                                        <option value="3">III</option>
                                        <option value="2">II</option>
                                        <option value="1">I (Tertinggi)</option>
                                    </select>
                                </div>
                                <div class="space-y-1.5">
                                    <label id="from-star-label" class="text-[11px] font-medium text-gray-400">Bintang Keberapa?</label>
                                    <input type="number" id="from-star" name="from_star" min="0" max="5" placeholder="0-5" value="0" class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-3 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue placeholder:text-gray-600">
                                </div>
                            </div>
                        </div>

                        <div class="bg-gaming-dark/40 border border-gray-800 p-4 rounded-xl space-y-4">
                            <span class="text-xs font-bold text-gaming-neonBlue tracking-wider uppercase block">Target Pencapaian:</span>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="space-y-1.5">
                                    <label class="text-[11px] font-medium text-gray-400">Menuju Rank</label>
                                    <select id="to-rank" name="to_rank" class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-3 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue text-gray-300">
                                        <option value="Grandmaster">Grandmaster</option>
                                        <option value="Epic" selected>Epic</option>
                                        <option value="Legend">Legend</option>
                                        <option value="Mythic">Mythic (1-24★)</option>
                                        <option value="Mythic Honor">Mythic Honor (25-49★)</option>
                                        <option value="Mythical Glory">Mythical Glory (50-99★)</option>
                                        <option value="Mythical Immortal">Mythical Immortal (100+★)</option>
                                    </select>
                                </div>
                                <div class="space-y-1.5" id="to-tier-wrapper">
                                    <label class="text-[11px] font-medium text-gray-400">Tier Tingkatan</label>
                                    <select id="to-tier" name="to_tier" class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-3 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue text-gray-300">
                                        <option value="5">V (Terendah)</option>
                                        <option value="4">IV</option>
                                        <option value="3">III</option>
                                        <option value="2">II</option>
                                        <option value="1">I (Tertinggi)</option>
                                    </select>
                                </div>
                                <div class="space-y-1.5">
                                    <label id="to-star-label" class="text-[11px] font-medium text-gray-400">Sampai Bintang?</label>
                                    <input type="number" id="to-star" name="to_star" min="1" max="5" placeholder="1-5" value="1" class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-3 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue placeholder:text-gray-600">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="glassmorphism p-6 rounded-2xl space-y-4">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-gaming-neonBlue flex items-center gap-2">
                            <span class="w-6 h-6 rounded-md bg-gaming-neonBlue/20 text-gaming-neonBlue flex items-center justify-center text-xs">3</span>
                            Metode Pembayaran
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="border border-gray-700 p-4 rounded-xl flex items-center justify-between cursor-pointer hover:border-gaming-neonBlue bg-gaming-dark/40 transition-colors">
                                <div class="flex items-center gap-2">
                                    <input type="radio" name="payment_method" value="QRIS" class="accent-gaming-neonBlue data-payment-radio" checked>
                                    <span class="text-xs font-bold text-white">QRIS E-Wallet</span>
                                </div>
                                <span class="text-[10px] text-gaming-neonGold font-bold">Otomatis</span>
                            </label>
                            <label class="border border-gray-700 p-4 rounded-xl flex items-center justify-between cursor-pointer hover:border-gaming-neonBlue bg-gaming-dark/40 transition-colors">
                                <div class="flex items-center gap-2">
                                    <input type="radio" name="payment_method" value="Bank BRI" class="accent-gaming-neonBlue data-payment-radio">
                                    <span class="text-xs font-bold text-white">Transfer Bank (BRI)</span>
                                </div>
                                <span class="text-[10px] text-gray-500">Manual</span>
                            </label>
                            <label class="border border-gray-700 p-4 rounded-xl flex items-center justify-between cursor-pointer hover:border-gaming-neonBlue bg-gaming-dark/40 transition-colors">
                                <div class="flex items-center gap-2">
                                    <input type="radio" name="payment_method" value="Dana" class="accent-gaming-neonBlue data-payment-radio">
                                    <span class="text-xs font-bold text-white">DANA</span>
                                </div>
                                <span class="text-[10px] text-gray-500">Manual</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 md:sticky md:top-24">
                    <div class="glassmorphism p-6 rounded-2xl border border-gaming-neonBlue/20 flex flex-col justify-between">
                        <div class="space-y-4">
                            <h4 class="text-sm font-bold tracking-wide text-white border-b border-gray-800 pb-3">Ringkasan Pesanan</h4>
                            <div class="space-y-3 text-xs">
                                <div class="flex flex-col gap-1 border-b border-gray-800/50 pb-2">
                                    <span class="text-gray-400">Produk Jasa:</span>
                                    <span id="summary-product" class="text-white font-semibold text-xs leading-relaxed">-</span>
                                </div>
                                <div class="flex flex-col gap-1.5 border-b border-gray-800/50 pb-2.5">
                                    <span class="text-gray-400">Rincian Kebutuhan Bintang:</span>
                                    <div id="summary-stars-detail" class="space-y-1 pl-1 text-[11px]">
                                        </div>
                                </div>
                                <div class="flex justify-between pt-1"><span class="text-gray-400">Metode</span><span id="summary-payment" class="text-white font-semibold">QRIS E-Wallet</span></div>
                                <div class="flex justify-between"><span class="text-gray-400">Status Pajak</span><span class="text-emerald-400 font-semibold">Bebas Biaya Admin</span></div>
                            </div>
                        </div>
                        <div class="pt-6 mt-6 border-t border-gray-800 space-y-4">
                            <div class="flex justify-between items-end">
                                <span class="text-xs text-gray-400">Total Harga</span>
                                <span id="total-price" class="text-xl font-black text-gaming-neonGold">Rp 0</span>
                            </div>
                            
                            <button type="button" id="btn-submit-order" onclick="submitJokiOrder()" class="w-full py-3.5 bg-gaming-neonBlue text-gaming-dark font-black rounded-xl text-xs uppercase tracking-wider hover:opacity-90 transition-opacity shadow-lg shadow-gaming-neonBlue/20 disabled:bg-gray-700 disabled:text-gray-400 disabled:cursor-not-allowed disabled:shadow-none">
                                Order Joki Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

  <script>
        const tierConfig = {
            'Grandmaster':       { baseStars: 0,   perStarPrice: 3000, isRoman: true,  maxStarPerTier: 5 },
            'Epic':              { baseStars: 25,  perStarPrice: 4000, isRoman: true,  maxStarPerTier: 5 },
            'Legend':            { baseStars: 50,  perStarPrice: 6000, isRoman: true,  maxStarPerTier: 5 },
            'Mythic':            { baseStars: 75,  perStarPrice: 10000, isRoman: false, minStar: 1, maxStar: 24 },
            'Mythic Honor':      { baseStars: 99,  perStarPrice: 13000, isRoman: false, minStar: 25, maxStar: 49 },
            'Mythical Glory':    { baseStars: 124, perStarPrice: 17000, isRoman: false, minStar: 50, maxStar: 99 },
            'Mythical Immortal':{ baseStars: 174, perStarPrice: 22000, isRoman: false, minStar: 100, maxStar: 5845 }
        };

        const fromRankSelect = document.getElementById('from-rank');
        const fromTierSelect = document.getElementById('from-tier');
        const fromTierWrapper = document.getElementById('from-tier-wrapper');
        const fromStarInput = document.getElementById('from-star');
        const fromStarLabel = document.getElementById('from-star-label');

        const toRankSelect = document.getElementById('to-rank');
        const toTierSelect = document.getElementById('to-tier');
        const toTierWrapper = document.getElementById('to-tier-wrapper');
        const toStarInput = document.getElementById('to-star');
        const toStarLabel = document.getElementById('to-star-label');
        
        const totalPriceDisplay = document.getElementById('total-price');
        const hiddenTotalPrice = document.getElementById('hidden-total-price');
        const summaryProduct = document.getElementById('summary-product');
        const summaryStarsDetail = document.getElementById('summary-stars-detail');
        const paymentRadios = document.querySelectorAll('.data-payment-radio');
        const summaryPayment = document.getElementById('summary-payment');
        const btnSubmitOrder = document.getElementById('btn-submit-order');

        // Target elemen input hero dan pesan error
        const requestHeroInput = document.getElementById('request-hero');
        const heroErrorMsg = document.getElementById('hero-error-msg');

        function getRomanText(val) {
            const mapping = { '5': 'V', '4': 'IV', '3': 'III', '2': 'II', '1': 'I' };
            return mapping[val] || '';
        }

        function updateFormUI() {
            const currentFrom = tierConfig[fromRankSelect.value];
            const currentTo = tierConfig[toRankSelect.value];

            if (currentFrom.isRoman) {
                fromTierWrapper.style.display = 'block';
                fromStarLabel.innerText = `Bintang saat ini (0-${currentFrom.maxStarPerTier})`;
                fromStarInput.min = 0;
                fromStarInput.max = currentFrom.maxStarPerTier;
                if (parseInt(fromStarInput.value) > currentFrom.maxStarPerTier) fromStarInput.value = currentFrom.maxStarPerTier;
            } else {
                fromTierWrapper.style.display = 'none';
                fromStarLabel.innerText = `Jumlah Bintang (${currentFrom.minStar}-${currentFrom.maxStar})`;
                fromStarInput.min = currentFrom.minStar;
                fromStarInput.max = currentFrom.maxStar;
                if (parseInt(fromStarInput.value) < currentFrom.minStar) fromStarInput.value = currentFrom.minStar;
                if (parseInt(fromStarInput.value) > currentFrom.maxStar) fromStarInput.value = currentFrom.maxStar;
            }

            if (currentTo.isRoman) {
                toTierWrapper.style.display = 'block';
                toStarLabel.innerText = `Sampai Bintang? (1-${currentTo.maxStarPerTier})`;
                toStarInput.min = 1;
                toStarInput.max = currentTo.maxStarPerTier;
                if (parseInt(toStarInput.value) > currentTo.maxStarPerTier) toStarInput.value = currentTo.maxStarPerTier;
            } else {
                toTierWrapper.style.display = 'none';
                toStarLabel.innerText = `Sampai Bintang (${currentTo.minStar}-${currentTo.maxStar})`;
                toStarInput.min = currentTo.minStar;
                toStarInput.max = currentTo.maxStar;
                if (parseInt(toStarInput.value) < currentTo.minStar) toStarInput.value = currentTo.minStar;
                if (parseInt(toStarInput.value) > currentTo.maxStar) toStarInput.value = currentTo.maxStar;
            }
        }

        function hitungJokiDinamis() {
            updateFormUI();

            // -----------------------------------------------------------------
            // VALIDASI 1: HANYA IZINKAN HURUF, SPASI, DAN KOMA (GAK BISA ANGKA / SIMBOL)
            // -----------------------------------------------------------------
            const nilaiInput = requestHeroInput.value;
            // RegEx ini mendeteksi jika ada karakter SELAIN huruf (a-z, A-Z), spasi, dan koma
            const karakterTerlarang = /[^a-zA-Z\s,]/g;

            if (karakterTerlarang.test(nilaiInput)) {
                // Hapus otomatis angka atau simbol yang diketik user secara real-time
                requestHeroInput.value = nilaiInput.replace(karakterTerlarang, '');
                
                if (heroErrorMsg) {
                    heroErrorMsg.innerText = "❌ Hanya boleh memasukkan teks huruf dan koma saja!";
                    heroErrorMsg.classList.remove('hidden');
                }
                
                totalPriceDisplay.innerText = 'Rp 0';
                hiddenTotalPrice.value = 0;
                summaryStarsDetail.innerHTML = `<span class="text-rose-500 font-bold">⚠️ Input Tidak Valid</span>`;
                summaryProduct.innerHTML = `Joki Rank MLBB <br><span class="text-rose-500 text-[11px] font-normal block mt-1">* Nama hero tidak boleh mengandung angka atau simbol!</span>`;
                btnSubmitOrder.disabled = true;
                return;
            }

            // -----------------------------------------------------------------
            // VALIDASI 2: WAJIB MINIMAL 3 HERO
            // -----------------------------------------------------------------
            const listHero = requestHeroInput.value.split(',').map(hero => hero.trim()).filter(Boolean);

            if (listHero.length < 3) {
                totalPriceDisplay.innerText = 'Rp 0';
                hiddenTotalPrice.value = 0;
                summaryStarsDetail.innerHTML = `<span class="text-rose-500 font-bold">⚠️ Hero Kurang</span>`;
                summaryProduct.innerHTML = `Joki Rank MLBB <br><span class="text-rose-500 text-[11px] font-normal block mt-1">* Anda wajib memasukkan minimal 3 hero sebelum melanjutkan order!</span>`;
                
                if (requestHeroInput.value.length > 0 && heroErrorMsg) {
                    heroErrorMsg.innerText = "❌ Mohon masukkan minimal 3 nama hero (pisahkan dengan koma).";
                    heroErrorMsg.classList.remove('hidden');
                }
                
                btnSubmitOrder.disabled = true;
                return; 
            } else {
                if (heroErrorMsg) heroErrorMsg.classList.add('hidden');
            }
            // -----------------------------------------------------------------

            const fromTierMain = fromRankSelect.value;
            const toTierMain = toRankSelect.value;

            let fromStar = parseInt(fromStarInput.value) || 0;
            let toStar = parseInt(toStarInput.value) || 0;

            let totalStartStars = tierConfig[fromTierMain].baseStars;
            let totalTargetStars = tierConfig[toTierMain].baseStars;

            if (tierConfig[fromTierMain].isRoman) {
                const subTierValue = parseInt(fromTierSelect.value); 
                const extraSubStars = (5 - subTierValue) * tierConfig[fromTierMain].maxStarPerTier;
                totalStartStars += extraSubStars + fromStar;
            } else {
                totalStartStars += (fromStar - tierConfig[fromTierMain].minStar + 1);
            }

            if (tierConfig[toTierMain].isRoman) {
                const subTierValue = parseInt(toTierSelect.value);
                const extraSubStars = (5 - subTierValue) * tierConfig[toTierMain].maxStarPerTier;
                totalTargetStars += extraSubStars + toStar;
            } else {
                totalTargetStars += (toStar - tierConfig[toTierMain].minStar + 1);
            }

            if (totalStartStars >= totalTargetStars) {
                totalPriceDisplay.innerText = 'Rp 0';
                hiddenTotalPrice.value = 0;
                summaryStarsDetail.innerHTML = `<span class="text-rose-500 font-bold">⚠️ Target Tidak Valid</span>`;
                summaryProduct.innerHTML = `Joki Rank MLBB <br><span class="text-rose-500 text-[11px] font-normal block mt-1">* Rank / Bintang asal tidak boleh melebihi target pesanan!</span>`;
                btnSubmitOrder.disabled = true;
                return;
            } else {
                btnSubmitOrder.disabled = false;
            }

            let totalBiaya = 0;
            let detailHTML = '';
            let currentCheckStars = totalStartStars;
            const tierOrder = ['Grandmaster', 'Epic', 'Legend', 'Mythic', 'Mythic Honor', 'Mythical Glory', 'Mythical Immortal'];
            
            for (let i = 0; i < tierOrder.length; i++) {
                const currentTierName = tierOrder[i];
                let startOfThisTier = tierConfig[currentTierName].baseStars;
                
                let endOfThisTier = 99999;
                if (i < tierOrder.length - 1) {
                    endOfThisTier = tierConfig[tierOrder[i+1]].baseStars;
                }

                if (totalTargetStars > startOfThisTier && currentCheckStars < endOfThisTier) {
                    const hitungMulai = Math.max(currentCheckStars, startOfThisTier);
                    const hitungSelesai = Math.min(totalTargetStars, endOfThisTier);
                    
                    if (hitungSelesai > hitungMulai) {
                        const jumlahBintangDiTierIni = hitungSelesai - hitungMulai;
                        totalBiaya += jumlahBintangDiTierIni * tierConfig[currentTierName].perStarPrice;
                        
                        let displayTierLabel = currentTierName;
                        if (currentTierName === 'Mythic') displayTierLabel = 'Mythic (1-24★)';
                        if (currentTierName === 'Mythic Honor') displayTierLabel = 'Mythic Honor (25-49★)';
                        if (currentTierName === 'Mythical Glory') displayTierLabel = 'Mythical Glory (50-99★)';
                        if (currentTierName === 'Mythical Immortal') displayTierLabel = 'Mythical Immortal (100+★)';

                        detailHTML += `
                            <div class="flex justify-between items-center text-gray-300">
                                <span>• ${displayTierLabel}</span>
                                <span class="font-bold text-gaming-neonBlue">${jumlahBintangDiTierIni} ★</span>
                            </div>`;
                            
                        currentCheckStars = hitungSelesai;
                    }
                }
            }

            summaryStarsDetail.innerHTML = detailHTML || `<span class="text-gray-600 italic">Tidak ada beban bintang</span>`;
            totalPriceDisplay.innerText = 'Rp ' + totalBiaya.toLocaleString('id-ID');
            
            hiddenTotalPrice.value = totalBiaya;

            let displayFrom = fromTierMain;
            if (tierConfig[fromTierMain].isRoman) displayFrom += ` ${getRomanText(fromTierSelect.value)}`;
            displayFrom += ` (${fromStar}★)`;

            let displayTo = toTierMain;
            if (tierConfig[toTierMain].isRoman) displayTo += ` ${getRomanText(toTierSelect.value)}`;
            displayTo += ` (${toStar}★)`;

            summaryProduct.innerHTML = `Joki Rank MLBB <br><span class="text-gaming-neonGold">${displayFrom}</span> <span class="text-gray-500">➔</span> <span class="text-gaming-neonBlue">${displayTo}</span>`;
        }

        // Daftarkan event listener
        [fromRankSelect, fromTierSelect, fromStarInput, toRankSelect, toTierSelect, toStarInput, requestHeroInput].forEach(element => {
            if(element) {
                element.addEventListener('change', hitungJokiDinamis);
                element.addEventListener('input', hitungJokiDinamis);
            }
        });

        paymentRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.checked) summaryPayment.innerText = this.value;
            });
        });

        hitungJokiDinamis();

        function submitJokiOrder() {
            @guest
                document.getElementById('loginModal').classList.remove('hidden');
                return;
            @endguest
            document.getElementById('form-joki').submit();
        }
    </script>

    <div id="loginModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/70">
        <div class="glassmorphism p-8 rounded-3xl w-full max-w-md mx-4 text-center">
            <div class="w-16 h-16 rounded-full bg-gaming-neonBlue/20 mx-auto flex items-center justify-center mb-4">
                <i class="fa-solid fa-user-lock text-3xl text-gaming-neonBlue"></i>
            </div>
            <h3 class="text-lg font-bold text-white mb-2">Harus Login Terlebih Dahulu</h3>
            <p class="text-sm text-gray-400 mb-6">Anda harus memiliki akun untuk melanjutkan pemesanan. Silakan login atau daftar terlebih dahulu.</p>
            <div class="flex gap-3 justify-center">
                <a href="{{ route('login') }}" class="px-6 py-2.5 rounded-xl bg-gaming-neonBlue text-gaming-dark font-bold text-sm hover:shadow-neon-blue transition-all">Login</a>
                <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-xl bg-gaming-accent text-gray-300 font-bold text-sm hover:text-white transition-all">Register</a>
            </div>
            <button onclick="document.getElementById('loginModal').classList.add('hidden')" class="mt-6 text-xs text-gray-500 hover:text-gray-300 transition-colors">Tutup</button>
        </div>
    </div>
</body>
</html>