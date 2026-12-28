<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RioRentalOutdoor') — Sewa Alat Outdoor &amp; Pendakian</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 font-sans antialiased">
    @php
        $user = auth()->user();
        $cartCount = $user && $user->isPelanggan() ? array_sum(session('cart', [])) : 0;
        $pendingVerifikasiCount = $user && $user->isAdmin()
            ? \App\Models\Penyewaan::where('status_sewa', 'Menunggu Verifikasi')->count()
            : 0;
    @endphp

    @if (!$user || !$user->isAdmin())
        <div class="bg-blue-600 text-white text-[11px] font-medium py-1.5 hidden sm:block">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-wrap items-center justify-center gap-x-8 gap-y-1">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Alat Bersih &amp; Terawat
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 10v-1"/></svg>
                    Harga Harian Transparan
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Verifikasi KTP &amp; Bayar Aman
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Buka Setiap Hari 08.00 – 21.00 WIB
                </span>
            </div>
        </div>
    @endif

    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ $user && $user->isAdmin() ? route('admin.dashboard') : route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-blue-600 text-white shadow-sm group-hover:bg-blue-700 transition">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 20h18L12 4 3 20z"/>
                            <path d="M9.5 20L12 14l2.5 6"/>
                        </svg>
                    </span>
                    <div>
                        <span class="block font-extrabold tracking-tight text-slate-900 text-base leading-none">RioRental<span class="text-blue-600">Outdoor</span></span>
                        <span class="block text-[10px] font-semibold text-slate-400 mt-0.5">Sewa Lebih Mudah. Siap Mendaki.</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-1 text-sm">
                    @if ($user && $user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.kategori.index') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('admin.kategori.*') ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            Kategori
                        </a>
                        <a href="{{ route('admin.alat.index') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('admin.alat.*') ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            Alat Outdoor
                        </a>
                        <a href="{{ route('admin.penyewaan.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg transition {{ request()->routeIs('admin.penyewaan.*') ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            <span>Penyewaan</span>
                            @if ($pendingVerifikasiCount > 0)
                                <span class="px-1.5 py-0.5 text-[11px] font-bold rounded-full bg-orange-500 text-white">{{ $pendingVerifikasiCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.pengembalian.index') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('admin.pengembalian.*') ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            Pengembalian
                        </a>
                    @else
                        <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('home') ? 'text-blue-600 font-bold border-b-2 border-blue-600 rounded-none' : 'text-slate-600 hover:text-blue-600 font-medium' }}">
                            Beranda
                        </a>
                        <a href="{{ route('katalog.index') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('katalog.*') ? 'text-blue-600 font-bold border-b-2 border-blue-600 rounded-none' : 'text-slate-600 hover:text-blue-600 font-medium' }}">
                            Katalog Alat
                        </a>
                        <a href="{{ route('home') }}#kategori" class="px-3.5 py-2 text-slate-600 hover:text-blue-600 font-medium transition">
                            Kategori
                        </a>
                        <a href="{{ route('home') }}#cara-sewa" class="px-3.5 py-2 text-slate-600 hover:text-blue-600 font-medium transition">
                            Cara Sewa
                        </a>
                        @if ($user && $user->isPelanggan())
                            <a href="{{ route('keranjang.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg transition {{ request()->routeIs('keranjang.*') || request()->routeIs('checkout.*') ? 'text-blue-600 font-bold bg-blue-50' : 'text-slate-600 hover:text-blue-600 font-medium' }}">
                                <span>Keranjang</span>
                                @if ($cartCount > 0)
                                    <span class="px-1.5 py-0.5 text-[11px] font-bold rounded-full bg-orange-500 text-white">{{ $cartCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('penyewaan.index') }}" class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('penyewaan.*') || request()->routeIs('pembayaran.*') ? 'text-blue-600 font-bold bg-blue-50' : 'text-slate-600 hover:text-blue-600 font-medium' }}">
                                Penyewaan Saya
                            </a>
                        @endif
                    @endif
                </nav>

                <div class="flex items-center gap-2.5">
                    @auth
                        <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-100 text-xs font-semibold text-slate-700">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            <span>{{ $user->nama }}</span>
                            <span class="text-slate-400">•</span>
                            <span class="capitalize text-slate-500">{{ $user->role }}</span>
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3.5 py-1.5 rounded-full text-xs font-semibold text-slate-600 border border-slate-200 hover:border-red-200 hover:bg-red-50 hover:text-red-700 transition">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-full text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-full text-sm font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-sm transition">
                            Daftar Akun
                        </a>
                    @endauth
                </div>
            </div>

            <div class="flex md:hidden flex-wrap gap-1.5 pb-3 text-xs font-medium border-t border-slate-100 pt-2">
                @if ($user && $user->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="px-2.5 py-1 rounded bg-slate-100 text-slate-800">Dashboard</a>
                    <a href="{{ route('admin.kategori.index') }}" class="px-2.5 py-1 rounded bg-slate-100 text-slate-800">Kategori</a>
                    <a href="{{ route('admin.alat.index') }}" class="px-2.5 py-1 rounded bg-slate-100 text-slate-800">Alat</a>
                    <a href="{{ route('admin.penyewaan.index') }}" class="px-2.5 py-1 rounded bg-slate-100 text-slate-800">Penyewaan ({{ $pendingVerifikasiCount }})</a>
                    <a href="{{ route('admin.pengembalian.index') }}" class="px-2.5 py-1 rounded bg-slate-100 text-slate-800">Pengembalian</a>
                @else
                    <a href="{{ route('home') }}" class="px-2.5 py-1 rounded bg-slate-100 text-slate-800">Beranda</a>
                    <a href="{{ route('katalog.index') }}" class="px-2.5 py-1 rounded bg-slate-100 text-slate-800">Katalog</a>
                    @if ($user && $user->isPelanggan())
                        <a href="{{ route('keranjang.index') }}" class="px-2.5 py-1 rounded bg-slate-100 text-slate-800">Keranjang ({{ $cartCount }})</a>
                        <a href="{{ route('penyewaan.index') }}" class="px-2.5 py-1 rounded bg-slate-100 text-slate-800">Penyewaan Saya</a>
                    @endif
                @endif
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if (session('success') || session('error') || $errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-5 space-y-2">
                @if (session('success'))
                    <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                        <div class="font-semibold mb-1">Periksa kembali isian Anda:</div>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-16 bg-white border-t border-slate-200 text-slate-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-8 text-sm">
            <div class="space-y-3">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-600 text-white">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 20h18L12 4 3 20z"/></svg>
                    </span>
                    <span class="font-extrabold text-slate-900">RioRental<span class="text-blue-600">Outdoor</span></span>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Penyewaan perlengkapan gunung &amp; camping terpercaya. Cek stok langsung, booking tanggal, upload KTP &amp; bukti bayar dalam satu sistem.
                </p>
            </div>

            <div>
                <h3 class="font-bold text-slate-900 text-xs uppercase tracking-wider mb-3">Navigasi</h3>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a></li>
                    <li><a href="{{ route('katalog.index') }}" class="hover:text-blue-600">Katalog Alat Outdoor</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-blue-600">Login Akun</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-blue-600">Registrasi Pelanggan</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold text-slate-900 text-xs uppercase tracking-wider mb-3">Ketentuan Sewa</h3>
                <ul class="space-y-2 text-xs text-slate-500">
                    <li>Jaminan foto KTP aktif saat checkout</li>
                    <li>Verifikasi transfer oleh Admin</li>
                    <li>Pengembalian tepat waktu bebas denda</li>
                    <li>Stok alat terpantau real-time</li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold text-slate-900 text-xs uppercase tracking-wider mb-3">Basecamp &amp; Kontak</h3>
                <ul class="space-y-2 text-xs text-slate-500">
                    <li>Buka Setiap Hari: 08.00 – 21.00 WIB</li>
                    <li>WhatsApp: 0812-3456-7890</li>
                    <li>Email: admin@riorental.com</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-100 py-4 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} RioRentalOutdoor. All rights reserved.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
