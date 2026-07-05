<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
         <title>Payment | DimzStore.id</title>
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
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif']
                    },
                    colors: {
                        gaming: {
                            dark: '#0B0F19',
                            card: '#161C2C',
                            neonBlue: '#00F0FF',
                            neonGold: '#FFC700',
                            accent: '#1E293B'
                        }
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
            <h1 class="text-lg font-bold tracking-wide">Konfirmasi <span class="text-gaming-neonGold">Pembayaran</span></h1>
        </div>
        @if($order->status == 'failed')
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-red-500/10 text-red-400 border border-red-500/30">Ditolak</span>
        @else
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-yellow-500/10 text-gaming-neonGold border border-gaming-neonGold/20">Pending Payment</span>
        @endif
    </div>

    <div class="max-w-4xl mx-auto px-4 pt-10">

        @if($order->status == 'failed' && $order->rejection_reason)
            <div class="bg-red-500/10 border border-red-500/30 rounded-2xl p-5 mb-8 text-center">
                <i class="fa-solid fa-circle-xmark text-3xl text-red-400 mb-3 block"></i>
                <h4 class="text-sm font-bold text-white mb-1">Pembayaran Ditolak</h4>
                <p class="text-xs text-red-400/80 leading-relaxed">{{ $order->rejection_reason }}</p>
                <a href="https://wa.me/6281216069789" target="_blank" class="inline-block mt-4 px-5 py-2 rounded-xl bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 text-xs font-semibold hover:bg-emerald-500/25 transition-all">
                    <i class="fa-brands fa-whatsapp mr-1"></i> Hubungi CS
                </a>
            </div>
        @else
        <div class="bg-amber-500/10 border border-amber-500/30 rounded-2xl p-4 mb-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
            <div class="space-y-1">
                <h4 class="text-sm font-bold text-white">Selesaikan Pembayaran Sebelum Melewati Batas Waktu</h4>
                <p class="text-xs text-gray-400">Pesanan otomatis dibatalkan oleh sistem jika waktu habis.</p>
            </div>
            <div class="flex items-center gap-2 bg-gaming-dark/80 px-4 py-2 rounded-xl border border-amber-500/40">
                <i class="fa-regular fa-clock text-gaming-neonGold text-lg animate-pulse"></i>
                <span id="countdown-timer" class="text-base font-black tracking-widest text-gaming-neonGold">29:59</span>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-5 gap-8 items-start">

            <div class="md:col-span-3 space-y-6">

                @if(($order->payment_method ?? '') == 'QRIS E-Wallet' || ($order->payment_method ?? '') == 'QRIS')
                <div class="glassmorphism p-6 rounded-2xl border border-gaming-neonBlue/20 text-center space-y-4">
                    <span class="text-xs font-bold tracking-wider text-gaming-neonBlue uppercase block">Metode Pembayaran: QRIS</span>

                    <div class="bg-white p-2 rounded-xl inline-block shadow-lg shadow-gaming-neonBlue/10 border border-gray-200">
                        <img src="{{ asset('assets/images/barcode.jpeg') }}"
                            alt="Qris"
                            class="w-72 h-auto mx-auto rounded-lg">
                    </div>

                    <div class="space-y-1 text-center">
                        <p class="text-xs font-medium text-gray-300">Pindai QRIS di atas menggunakan e-wallet favorit Anda</p>
                        <p class="text-[10px] text-gray-500">(Dana, OVO, GoPay, LinkAja, ShopeePay atau Mobile Banking)</p>
                    </div>
                </div>

                @elseif(str_contains(strtolower($order->payment_method ?? ''), 'dana'))
                <div class="glassmorphism p-6 rounded-2xl space-y-4">
                    <span class="text-xs font-bold tracking-wider text-gaming-neonGold uppercase block">Instruksi Transfer DANA</span>

                    <div class="bg-gaming-dark/60 p-4 rounded-xl border border-gray-800 space-y-3">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400">Metode Pembayaran:</span>
                            <span class="text-white font-bold">{{ $order->payment_method }}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400">Nomor HP DANA:</span>
                            <div class="flex items-center gap-2">
                                <span id="norek-text" class="text-gaming-neonBlue font-mono font-black tracking-wide text-sm">081216069789</span>
                                <button onclick="copyToClipboard('norek-text')" class="text-gray-400 hover:text-white transition-colors p-1" title="Salin Nomor HP DANA"><i class="fa-regular fa-copy"></i></button>
                            </div>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400">Atas Nama (A/N):</span>
                            <span class="text-white font-semibold">Dimas Candra Santoso</span>
                        </div>
                    </div>
                    <p class="text-[11px] text-amber-400/80 leading-relaxed"><i class="fa-solid fa-circle-info"></i> Penting: Pastikan nominal transfer Anda sama persis sehingga untuk mempermudah pengecekan.</p>
                </div>

                @elseif(str_contains(strtolower($order->payment_method ?? ''), 'bri'))
                <div class="glassmorphism p-6 rounded-2xl space-y-4">
                    <span class="text-xs font-bold tracking-wider text-gaming-neonGold uppercase block">Instruksi Transfer BANK BRI</span>

                    <div class="bg-gaming-dark/60 p-4 rounded-xl border border-gray-800 space-y-3">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400">Metode Pembayaran:</span>
                            <span class="text-white font-bold">{{ $order->payment_method }}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400">Nomor Rekening BRI:</span>
                            <div class="flex items-center gap-2">
                                <span id="norek-text" class="text-gaming-neonBlue font-mono font-black tracking-wide text-sm">341201023456531</span>
                                <button onclick="copyToClipboard('norek-text')" class="text-gray-400 hover:text-white transition-colors p-1" title="Salin Rekening BRI"><i class="fa-regular fa-copy"></i></button>
                            </div>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400">Atas Nama (A/N):</span>
                            <span class="text-white font-semibold">Dimas Candra Santoso</span>
                        </div>
                    </div>
                    <p class="text-[11px] text-amber-400/80 leading-relaxed"><i class="fa-solid fa-circle-info"></i> Penting: Pastikan nominal transfer Anda sama persis sehingga untuk mempermudah pengecekan.</p>
                </div>

                @else
                <div class="glassmorphism p-6 rounded-2xl space-y-4">
                    <span class="text-xs font-bold tracking-wider text-gaming-neonGold uppercase block">Instruksi Transfer Manual</span>

                    <div class="bg-gaming-dark/60 p-4 rounded-xl border border-gray-800 space-y-3">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400">Metode Pembayaran:</span>
                            <span class="text-white font-bold">{{ $order->payment_method ?? 'Transfer Bank' }}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400">Nomor Rekening / No HP:</span>
                            <div class="flex items-center gap-2">
                                <span id="norek-text" class="text-gaming-neonBlue font-mono font-black tracking-wide text-sm">081216069789</span>
                                <button onclick="copyToClipboard('norek-text')" class="text-gray-400 hover:text-white transition-colors p-1" title="Salin Rekening"><i class="fa-regular fa-copy"></i></button>
                            </div>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-gray-400">Atas Nama (A/N):</span>
                            <span class="text-white font-semibold">Dimas Candra Santoso</span>
                        </div>
                    </div>
                    <p class="text-[11px] text-amber-400/80 leading-relaxed"><i class="fa-solid fa-circle-info"></i> Penting: Pastikan nominal transfer Anda sama persis sehingga untuk mempermudah pengecekan.</p>
                </div>
                @endif

                <div class="glassmorphism p-6 rounded-2xl space-y-4 text-center">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Sudah Melakukan Pembayaran?</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">Upload bukti pembayaran Anda untuk dikonfirmasi oleh admin.</p>

                    @if($order->payment_proof)
                        <div class="p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
                            <p class="text-emerald-400 text-xs font-semibold"><i class="fa-solid fa-check-circle mr-1"></i> Bukti pembayaran sudah diupload</p>
                        </div>
                    @else
                    <form action="{{ route('payment.upload-proof', $invoice_id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div class="border-2 border-dashed border-gray-700 rounded-xl p-4 text-center cursor-pointer hover:border-gaming-neonBlue/50 transition"
                             onclick="document.getElementById('proofInput').click()">
                            <i class="fa-solid fa-cloud-upload-alt text-2xl text-gray-500 mb-1"></i>
                            <p class="text-gray-400 text-xs" id="fileName">Klik untuk upload bukti</p>
                        </div>
                        <input type="file" name="payment_proof" id="proofInput" accept="image/jpeg,image/png,image/jpg"
                               class="hidden" onchange="document.getElementById('fileName').textContent = this.files[0].name" required>
                        @error('payment_proof') <p class="field-error text-xs"><i class="fas fa-info-circle"></i> {{ $message }}</p> @enderror
                        <button type="submit" class="w-full py-3 bg-gaming-neonBlue text-gaming-dark font-black rounded-xl text-xs uppercase tracking-wider hover:opacity-90 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-upload"></i> Upload Bukti Pembayaran
                        </button>
                    </form>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        <a href="{{ route('user.orders.index') }}" class="w-full py-3 bg-gaming-neonBlue text-gaming-dark font-black rounded-xl text-xs uppercase tracking-wider hover:opacity-90 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-rotate"></i> Cek Status Pembayaran
                        </a>
                        <a href="https://wa.me/6281216069789" target="_blank" class="w-full py-3 bg-emerald-500/10 text-emerald-400 font-bold border border-emerald-500/30 rounded-xl text-xs uppercase tracking-wider hover:bg-emerald-500/20 transition-all flex items-center justify-center gap-2">
                            <i class="fa-brands fa-whatsapp text-base"></i> Hubungi CS WhatsApp
                        </a>
                    </div>
                </div>

            </div>

            <div class="md:col-span-2 space-y-6">
                <div class="glassmorphism p-6 rounded-2xl border border-gray-800 flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="border-b border-gray-800 pb-3 flex justify-between items-center">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-white">Detail Tagihan</h4>
                            <span class="text-[10px] font-mono font-semibold text-gray-500">#{{ $order->invoice_id ?? 'INV-20260622' }}</span>
                        </div>

                        <div class="space-y-3.5 text-xs">
                            @if($type == 'joki')
                            <div class="flex justify-between items-start border-b border-gray-800/40 pb-2.5">
                                <span class="text-gray-400">Jasa Produk:</span>
                                <div class="text-right">
                                    <span class="text-white font-semibold block">Joki Rank MLBB</span>
                                    <span class="text-[10px] text-gaming-neonBlue block mt-0.5">{{ $order->from_rank ?? 'Legend V' }} ➔ {{ $order->to_rank ?? 'Mythic' }}</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center border-b border-gray-800/40 pb-2.5">
                                <span class="text-gray-400">Target Tambahan:</span>
                                <span class="text-gray-300 font-medium">{{ $order->total_stars ?? ($order->total_stars ?? '') }} Bintang</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-gray-800/40 pb-2.5">
                                <span class="text-gray-400">Akun Log-in:</span>
                                <span class="text-gray-300 font-mono">{{ $order->login_via ?? 'Moonton' }}</span>
                            </div>
                            @elseif($type == 'topup')
                            <div class="flex justify-between items-start border-b border-gray-800/40 pb-2.5">
                                <span class="text-gray-400">Produk:</span>
                                <div class="text-right">
                                    <span class="text-white font-semibold block">Top Up Diamond</span>
                                    <span class="text-[10px] text-gaming-neonBlue block mt-0.5">User ID: {{ $order->user_id_game ?? '-' }} ({{ $order->zone_id_game ?? '-' }})</span>
                                </div>
                            </div>
                            <div class="border-b border-gray-800/40 pb-2.5 space-y-1.5">
                                <span class="text-gray-400 block mb-1">Paket Dibeli:</span>
                                @forelse($order->items ?? [] as $item)
                                <div class="flex justify-between items-center text-[11px] pl-1">
                                    <span class="text-gray-300">{{ $item->product_display_name }} <b class="text-gaming-neonBlue ml-1">x{{ $item->quantity }}</b></span>
                                    <span class="font-medium text-white">Rp {{ number_format($item->price_snapshot * $item->quantity, 0, ',', '.') }}</span>
                                </div>
                                @empty
                                <span class="text-gray-500 italic text-[11px]">-</span>
                                @endforelse
                            </div>
                            @endif
                            <div class="flex justify-between items-center border-b border-gray-800/40 pb-2.5">
                                <span class="text-gray-400">Subtotal:</span>
                                <span class="text-gray-300">Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center border-b border-gray-800/40 pb-2.5">
                                <span class="text-gray-400">Biaya Layanan:</span>
                                <span class="text-emerald-400 font-medium">Rp 0 (Free)</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 mt-6 border-t border-gray-800 text-center bg-gaming-dark/40 p-4 rounded-xl border border-gray-800/80">
                        <span class="text-[10px] uppercase font-bold tracking-widest text-gray-500 block mb-1">TOTAL HARGA YANG HARUS DIBAYAR</span>
                        <div class="flex justify-center items-center gap-2">
                            <span id="amount-text" class="text-2xl font-black text-gaming-neonGold tracking-wide">Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}</span>
                            <button onclick="copyToClipboard('amount-text', true)" class="text-gray-400 hover:text-gaming-neonGold transition-colors text-sm p-1" title="Salin Nominal"><i class="fa-regular fa-copy"></i></button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div id="toast-notif" class="fixed bottom-6 right-6 bg-gaming-card border border-gaming-neonBlue text-white px-5 py-3 rounded-xl shadow-2xl opacity-0 translate-y-4 pointer-events-none transition-all duration-300 z-50 flex items-center gap-2 text-xs font-semibold">
        <i class="fa-solid fa-circle-check text-gaming-neonBlue text-sm"></i>
        <span id="toast-msg">Teks berhasil disalin!</span>
    </div>

    <script>
        // 1. Logika Hitung Mundur Otomatis (30 Menit)
        let totalSeconds = 30 * 60;
        const countdownElement = document.getElementById('countdown-timer');

        const timerInterval = setInterval(() => {
            let minutes = Math.floor(totalSeconds / 60);
            let seconds = totalSeconds % 60;

            minutes = minutes < 10 ? '0' + minutes : minutes;
            seconds = seconds < 10 ? '0' + seconds : seconds;

            countdownElement.innerText = `${minutes}:${seconds}`;

            if (totalSeconds <= 0) {
                clearInterval(timerInterval);
                countdownElement.innerText = "EXPIRED";
                countdownElement.classList.add('text-red-500');
            }
            totalSeconds--;
        }, 1000);

        // 2. Fungsi Salin Teks Otomatis (Clipboard Copy)
        function copyToClipboard(elementId, cleanNumber = false) {
            const textElement = document.getElementById(elementId);
            if(!textElement) return;
            
            let textToCopy = textElement.innerText;

            if (cleanNumber) {
                textToCopy = textToCopy.replace('Rp ', '').replace(/\./g, '');
            }

            navigator.clipboard.writeText(textToCopy).then(() => {
                const toast = document.getElementById('toast-notif');
                const toastMsg = document.getElementById('toast-msg');

                toastMsg.innerText = cleanNumber ? "Nominal dibersihkan & berhasil disalin!" : "Berhasil disalin ke papan klip!";

                toast.classList.remove('opacity-0', 'translate-y-4', 'pointer-events-none');

                setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-4', 'pointer-events-none');
                }, 2500);
            }).catch(err => {
                console.error('Gagal menyalin teks: ', err);
            });
        }
    </script>
</body>

</html>