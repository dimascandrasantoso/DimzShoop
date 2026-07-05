<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Dashboard Top Up Diamond | ML Store</title>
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
        /* Style dinamis saat kuantitas paket > 0 */
        .dm-card.active {
            border-color: #00F0FF !important;
            background: rgba(0, 240, 255, 0.06) !important;
            box-shadow: 0 0 15px rgba(0, 240, 255, 0.1);
        }
        @keyframes slideIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-gaming-dark text-gray-100 font-sans min-h-screen pb-20">

    <div class="border-b border-gaming-accent bg-gaming-card/50 px-6 py-4 flex items-center justify-between sticky top-0 z-50 backdrop-blur-md">
        <div class="flex items-center gap-3">
            <a href="/" class="text-gray-400 hover:text-gaming-neonBlue transition-colors"><i class="fa-solid fa-arrow-left text-lg"></i></a>
            <img src="{{ asset('assets/images/diamond.png') }}" alt="Diamond" class="w-10 h-10 object-contain">
            <h1 class="text-lg font-bold tracking-wide">Top Up <span class="text-gaming-neonBlue">Diamond Mlbb</span></h1>
        </div>
        <span class="text-xs font-semibold px-3 py-1 rounded-full bg-gaming-neonBlue/10 text-gaming-neonBlue border border-gaming-neonBlue/20">Proses 1 Menit</span>
    </div>

    @if ($errors->any())
    <div class="max-w-5xl mx-auto px-4 pt-6">
        <div class="alert alert-error">
            <div class="flex-1">
                <p class="font-semibold text-sm"><i class="fas fa-exclamation-circle mr-2"></i> Gagal memproses pesanan:</p>
                <ul class="mt-2 space-y-1 text-xs text-red-300 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <form id="form-topup" action="{{ route('topup.order') }}" method="POST" onsubmit="event.preventDefault(); submitForm();" class="max-w-5xl mx-auto px-4 py-10 grid md:grid-cols-3 gap-8 items-start">
    @csrf
        
       <div class="md:col-span-2 space-y-6">
            
            <div class="glassmorphism p-6 rounded-2xl space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-gaming-neonBlue flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md bg-gaming-neonBlue/20 text-gaming-neonBlue flex items-center justify-center text-xs">1</span>
                    Masukkan ID Game
                </h3>
                <div class="grid grid-cols-3 gap-4">
                    <div class="col-span-2">
                        <input type="text" name="user_id" placeholder="User ID" class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue placeholder:text-gray-600" required>
                    </div>
                    <div>
                        <input type="text" name="zone_id" placeholder="(Zone ID)" class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue text-center placeholder:text-gray-600" required>
                    </div>
                </div>
                <p class="text-[10px] text-gray-400">Contoh: 12345678 (2134). Ketuk ikon profil Anda di sudut kiri atas layar game untuk melihat ID Anda.</p>
            </div>

            <div class="glassmorphism p-6 rounded-2xl space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-gaming-neonBlue flex items-center gap-2">
                        <span class="w-6 h-6 rounded-md bg-gaming-neonBlue/20 text-gaming-neonBlue flex items-center justify-center text-xs">2</span>
                        Pilih Diamond
                    </h3>
                </div>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @php
                        $diamonds = $products->map(fn($p) => [
                            'id' => $p->id,
                            'amt' => $p->name,
                            'price' => $p->price,
                            'image' => $p->image_url,
                            'display_price' => 'Rp ' . number_format($p->price, 0, ',', '.'),
                        ])->toArray();
                    @endphp

                    @forelse($diamonds as $dm)
                    <div class="dm-card glassmorphism p-4 rounded-xl flex flex-col justify-between h-40 border border-gray-800 transition-all duration-200" data-id="{{ $dm['id'] }}" data-price="{{ $dm['price'] }}" data-name="{{ $dm['amt'] }}">
                        <div class="flex justify-between items-start w-full">
                            @if($dm['image'])
                                <img src="{{ $dm['image'] }}" alt="{{ $dm['amt'] }}" class="w-8 h-8 object-contain">
                            @else
                                <i class="fa-solid fa-gem text-lg text-cyan-400 filter drop-shadow-[0_0_4px_rgba(34,211,238,0.4)]"></i>
                            @endif
                            
                            <span class="qty-badge hidden text-[10px] bg-gaming-neonBlue text-gaming-dark font-extrabold px-1.5 py-0.5 rounded">
                                0x
                            </span>
                        </div>
                        
                        <div class="mt-1">
                            <h4 class="text-xs font-bold text-white tracking-wide">{{ $dm['amt'] }}</h4>
                            <p class="text-[11px] font-semibold text-gaming-neonGold mt-0.5">{{ $dm['display_price'] }}</p>
                        </div>

                        <div class="flex items-center justify-between mt-2 pt-2 border-t border-gray-800/60">
                            <button type="button" class="btn-minus w-6 h-6 rounded-md bg-gray-800 hover:bg-gray-700 text-gray-300 flex items-center justify-center text-xs transition-colors"><i class="fa-solid fa-minus"></i></button>
                            <span class="qty-val text-xs font-bold text-gray-400">0</span>
                            <button type="button" class="btn-plus w-6 h-6 rounded-md bg-gaming-neonBlue/20 hover:bg-gaming-neonBlue/40 text-gaming-neonBlue flex items-center justify-center text-xs transition-colors"><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-8 text-gray-500">
                        <i class="fa-solid fa-gem text-2xl mb-2 block"></i>
                        Belum ada paket diamond tersedia
                    </div>
                    @endforelse
                </div>
            </div>

            <div class="glassmorphism p-6 rounded-2xl space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-gaming-neonBlue flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md bg-gaming-neonBlue/20 text-gaming-neonBlue flex items-center justify-center text-xs">3</span>
                    Metode Pembayaran
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    
                    <label for="pay-qris" class="border border-gray-700 p-4 rounded-xl flex items-center justify-between cursor-pointer hover:border-gaming-neonBlue bg-gaming-dark/40 transition-colors">
                        <div class="flex items-center gap-2 pointer-events-none">
                            <input type="radio" id="pay-qris" name="payment_method" value="QRIS E-Wallet" class="accent-gaming-neonBlue data-payment-radio pointer-events-auto" checked>
                            <span class="text-xs font-bold text-white">QRIS E-Wallet</span>
                        </div>
                        <span class="text-[10px] text-gaming-neonGold font-bold">Otomatis</span>
                    </label>
                    
                    <label for="pay-bri" class="border border-gray-700 p-4 rounded-xl flex items-center justify-between cursor-pointer hover:border-gaming-neonBlue bg-gaming-dark/40 transition-colors">
                        <div class="flex items-center gap-2 pointer-events-none">
                            <input type="radio" id="pay-bri" name="payment_method" value="Transfer Bank (BRI)" class="accent-gaming-neonBlue data-payment-radio pointer-events-auto">
                            <span class="text-xs font-bold text-white">Transfer Bank (BRI)</span>
                        </div>
                        <span class="text-[10px] text-gray-500">Manual</span>
                    </label>
                    
                    <label for="pay-dana" class="border border-gray-700 p-4 rounded-xl flex items-center justify-between cursor-pointer hover:border-gaming-neonBlue bg-gaming-dark/40 transition-colors">
                        <div class="flex items-center gap-2 pointer-events-none">
                            <input type="radio" id="pay-dana" name="payment_method" value="Dana" class="accent-gaming-neonBlue data-payment-radio pointer-events-auto">
                            <span class="text-xs font-bold text-white">Dana</span>
                        </div>
                        <span class="text-[10px] text-gaming-neonGold font-bold">Otomatis</span>
                    </label>

                </div>
            </div>

        </div>

        <div class="space-y-6 md:sticky md:top-24">
            <div class="glassmorphism p-6 rounded-2xl border border-gaming-neonBlue/20 flex flex-col justify-between">
                <div class="space-y-4">
                    <h4 class="text-sm font-bold tracking-wide text-white border-b border-gray-800 pb-3">Ringkasan Pesanan</h4>
                    <div class="space-y-3 text-xs">
                        <div class="flex flex-col gap-2 border-b border-gray-800/40 pb-3">
                            <span class="text-gray-400">Produk Terpilih:</span>
                            <div id="summary-product-list" class="space-y-1.5 text-white font-medium pl-1">
                                <span class="text-gray-500 italic text-[11px]">- Belum ada paket dipilih -</span>
                            </div>
                        </div>
                        <div class="flex justify-between"><span class="text-gray-400">Metode</span><span id="summary-payment" class="text-white font-semibold">QRIS E-Wallet</span></div>
                        <div class="flex justify-between"><span class="text-gray-400">Status Pajak</span><span class="text-emerald-400 font-semibold">Bebas Biaya Admin</span></div>
                    </div>
                </div>
                <div class="pt-6 mt-6 border-t border-gray-800 space-y-4">
                    <div class="flex justify-between items-end">
                        <span class="text-xs text-gray-400">Total Harga</span>
                        <span id="total-price" class="text-xl font-black text-gaming-neonGold">Rp 0</span>
                    </div>
                    
                    <input type="hidden" id="final-checkout-data" name="checkout_items" value="">
                    
                    <button type="submit" id="btn-submit-order" class="w-full py-3.5 bg-gaming-neonBlue text-gaming-dark font-black rounded-xl text-xs uppercase tracking-wider hover:opacity-90 transition-opacity shadow-lg shadow-gaming-neonBlue/20">
    topup sekarang
</button>
                </div>
            </div>
        </div>

    </form>

    <script>
        const dmCards = document.querySelectorAll('.dm-card');
        const summaryProductList = document.getElementById('summary-product-list');
        const totalPriceDisplay = document.getElementById('total-price');
        const finalCheckoutData = document.getElementById('final-checkout-data');

        let cartData = {};

        function updateCartAndUI() {
            let totalHargaAll = 0;
            let listHTML = '';
            let checkoutItemsArray = [];

            dmCards.forEach(card => {
                const id = card.getAttribute('data-id');
                const name = card.getAttribute('data-name');
                const price = parseInt(card.getAttribute('data-price'));
                
                const qty = cartData[id] || 0;

                const qtyValSpan = card.querySelector('.qty-val');
                const qtyBadge = card.querySelector('.qty-badge');

                qtyValSpan.innerText = qty;

                if (qty > 0) {
                    card.classList.add('active');
                    qtyBadge.classList.remove('hidden');
                    qtyBadge.innerText = `${qty}x`;
                    qtyValSpan.classList.add('text-gaming-neonBlue');

                    const subTotal = price * qty;
                    totalHargaAll += subTotal;

                    listHTML += `
                        <div class="flex justify-between items-center bg-gaming-dark/40 p-2 rounded-lg border border-gray-800 text-[11px]">
                            <span class="text-gray-300">${name} <b class="text-gaming-neonBlue ml-1">x${qty}</b></span>
                            <span class="font-bold text-gaming-neonGold">Rp ${subTotal.toLocaleString('id-ID')}</span>
                        </div>`;

                    checkoutItemsArray.push({ id: id, name: name, qty: qty, price: price });
                } else {
                    card.classList.remove('active');
                    qtyBadge.classList.add('hidden');
                    qtyValSpan.classList.remove('text-gaming-neonBlue');
                    qtyValSpan.classList.add('text-gray-400');
                }
            });

            if (checkoutItemsArray.length > 0) {
                summaryProductList.innerHTML = listHTML;
                totalPriceDisplay.innerText = 'Rp ' + totalHargaAll.toLocaleString('id-ID');
                finalCheckoutData.value = JSON.stringify(checkoutItemsArray);
            } else {
                summaryProductList.innerHTML = `<span class="text-gray-500 italic text-[11px]">- Belum ada paket dipilih -</span>`;
                totalPriceDisplay.innerText = 'Rp 0';
                finalCheckoutData.value = '';
            }
        }

        dmCards.forEach(card => {
            const id = card.getAttribute('data-id');
            const btnPlus = card.querySelector('.btn-plus');
            const btnMinus = card.querySelector('.btn-minus');

            btnPlus.addEventListener('click', (e) => {
                e.preventDefault();
                if (!cartData[id]) cartData[id] = 0;
                cartData[id]++;
                updateCartAndUI();
            });

            btnMinus.addEventListener('click', (e) => {
                e.preventDefault();
                if (cartData[id] && cartData[id] > 0) {
                    cartData[id]--;
                    if (cartData[id] === 0) delete cartData[id];
                }
                updateCartAndUI();
            });
        });

        const paymentRadios = document.querySelectorAll('.data-payment-radio');
        const summaryPayment = document.getElementById('summary-payment');

        paymentRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.checked) {
                    summaryPayment.innerText = this.value;
                }
            });
            
            if (radio.checked) {
                summaryPayment.innerText = radio.value;
            }
        });

        function showToast(msg, type = 'error') {
            const existing = document.getElementById('toast-alert');
            if (existing) existing.remove();
            const toast = document.createElement('div');
            toast.id = 'toast-alert';
            toast.className = 'fixed top-6 right-6 z-50 px-5 py-3 rounded-xl shadow-2xl flex items-center gap-3 text-sm font-semibold transition-all duration-300';
            const icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle', warning: 'fa-exclamation-triangle' };
            const colors = { success: 'bg-emerald-500/20 border border-emerald-500/30 text-emerald-400', error: 'bg-red-500/20 border border-red-500/30 text-red-400', warning: 'bg-yellow-500/20 border border-yellow-500/30 text-yellow-400' };
            toast.className += ' ' + (colors[type] || colors.error);
            toast.innerHTML = '<i class="fas ' + (icons[type] || icons.error) + '"></i> ' + msg;
            toast.style.animation = 'slideIn 0.3s ease';
            document.body.appendChild(toast);
            setTimeout(() => { toast.style.opacity = '0'; toast.style.transform = 'translateY(-10px)'; setTimeout(() => toast.remove(), 300); }, 3500);
        }

        function submitForm() {
            @guest
                document.getElementById('loginModal').classList.remove('hidden');
                return;
            @endguest

            const userId = document.querySelector('input[name="user_id"]').value.trim();
            const zoneId = document.querySelector('input[name="zone_id"]').value.trim();

            if (userId === '') {
                showToast('Silakan masukkan User ID.', 'warning');
                return;
            }

            if (zoneId === '') {
                showToast('Silakan masukkan Zone ID.', 'warning');
                return;
            }

            if (finalCheckoutData.value === '') {
                showToast('Silakan pilih nominal diamond terlebih dahulu sebelum melakukan checkout.', 'warning');
                return;
            }

            document.getElementById('form-topup').submit();
        }

        updateCartAndUI();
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