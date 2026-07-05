<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | DimzStore</title>
    <link rel="icon" href="{{ asset('assets/images/logotoko.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'] },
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
                    }
                }
            }
        }
    </script>
    <style>
        .glassmorphism {
            background: rgba(22, 28, 44, 0.65);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        @media (max-width: 640px) {
            .touch-target { min-height: 44px; }
        }
    </style>
</head>
<body class="bg-gaming-dark text-gray-100 font-sans min-h-screen">

    <nav class="glassmorphism border-b border-gaming-accent/60 px-6 py-4">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <a href="/" class="text-xl font-black tracking-wider text-white">
                Dimz<span class="text-gaming-neonBlue">Store</span>
            </a>
            <a href="/" class="text-sm text-gray-400 hover:text-gaming-neonBlue transition-colors">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-6 sm:py-10 space-y-6 sm:space-y-8">

        {{-- Edit Profile --}}
        <div class="glassmorphism p-5 sm:p-8 rounded-2xl">
            <h2 class="text-2xl font-bold text-white mb-6 flex items-center gap-3">
                <i class="fa-solid fa-user-edit text-gaming-neonBlue"></i> Edit Profile
            </h2>

            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 text-sm flex items-center gap-3">
                    <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('failed'))
                <div class="mb-6 p-4 rounded-xl bg-red-500/20 border border-red-500/30 text-red-400 text-sm flex items-center gap-3">
                    <i class="fa-solid fa-exclamation-circle"></i> {{ session('failed') }}
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <div class="flex items-start gap-6 mb-4">
                    <div class="shrink-0">
                        <div class="w-24 h-24 rounded-full overflow-hidden border-2 border-gaming-neonBlue/50 bg-gaming-card flex items-center justify-center">
                            @php $photo = Auth::user()->photo_url; @endphp
                            @if($photo)
                                <img src="{{ $photo }}" alt="Photo" class="w-full h-full object-cover">
                            @else
                                <span class="text-3xl font-bold text-gaming-neonBlue">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="space-y-1.5 flex-1">
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Foto Profile</label>
                        <input type="file" name="photo" accept="image/jpeg,image/png,image/jpg"
                            class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gaming-accent file:text-gaming-neonBlue hover:file:bg-gaming-neonBlue hover:file:text-gaming-dark transition-all">
                        <p class="text-[10px] text-gray-500">Format: JPG/PNG. Maks: 2MB</p>
                        @error('photo') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                            class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue transition-colors placeholder:text-gray-600">
                        @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Email</label>
                        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                            class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue transition-colors placeholder:text-gray-600">
                        @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">No. HP</label>
                        <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}"
                            class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue transition-colors placeholder:text-gray-600">
                        @error('phone') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <button type="submit"
                    class="px-8 py-3 rounded-xl bg-gaming-neonBlue text-gaming-dark font-bold text-sm hover:shadow-neon-blue transition-all">
                    <i class="fa-solid fa-save mr-2"></i> Simpan Profile
                </button>
            </form>
        </div>

        {{-- Change Password --}}
        <div class="glassmorphism p-5 sm:p-8 rounded-2xl">
            <h2 class="text-2xl font-bold text-white mb-6 flex items-center gap-3">
                <i class="fa-solid fa-key text-gaming-neonGold"></i> Ubah Password
            </h2>

            <form action="{{ route('profile.change-password') }}" method="POST" class="space-y-5 max-w-md">
                @csrf
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Password Saat Ini</label>
                    <input type="password" name="current_password"
                        class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue transition-colors placeholder:text-gray-600">
                    @error('current_password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Password Baru</label>
                    <input type="password" name="password"
                        class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue transition-colors placeholder:text-gray-600">
                    @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation"
                        class="w-full bg-gaming-dark/60 border border-gray-700/80 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-gaming-neonBlue transition-colors placeholder:text-gray-600">
                </div>
                <button type="submit"
                    class="px-8 py-3 rounded-xl bg-gaming-neonGold text-gaming-dark font-bold text-sm hover:shadow-lg transition-all">
                    <i class="fa-solid fa-lock mr-2"></i> Ubah Password
                </button>
            </form>
        </div>

    </div>
</body>
</html>
