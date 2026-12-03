<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RioRentalOutdoor') — Sewa Alat Camping & Outdoor</title>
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
                    },
                    colors: {
                        forest: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                            950: '#052e16',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen flex flex-col bg-stone-50 text-slate-800 antialiased">
    @php
        $user = auth()->user();
        $cartCount = $user && $user->isPelanggan() ? array_sum(session('cart', [])) : 0;
        $pendingVerifikasiCount = $user && $user->isAdmin()
            ? \App\Models\Penyewaan::where('status_sewa', 'Menunggu Verifikasi')->count()
            : 0;
    @endphp

    <header class="sticky top-0 z-40 bg-forest-950/95 backdrop-blur border-b border-forest-800/60 text-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ $user && $user->isAdmin() ? route('admin.dashboard') : route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-amber-500 text-forest-950 shadow-sm group-hover:bg-amber-400 transition">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 20h18L12 4 3 20z"/>
                            <path d="M12 4v16"/>
                            <path d="M8.5 20L12 13l3.5 7"/>
                        </svg>
                    </span>
                    <div>
                        <div class="font-extrabold tracking-tight text-base leading-none">RioRentalOutdoor</div>
                        <div class="text-[11px] text-emerald-200/80 font-medium mt-0.5">Sewa Peralatan Outdoor</div>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                    @if ($user && $user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-forest-800 text-white' : 'text-emerald-100/85 hover:bg-forest-900 hover:text-white' }}">
                            Dashboard Admin
                        </a>
                        <a href="{{ route('admin.kategori.index') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.kategori.*') ? 'bg-forest-800 text-white' : 'text-emerald-100/85 hover:bg-forest-900 hover:text-white' }}">
                            Kategori
                        </a>
                        <a href="{{ route('admin.alat.index') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.alat.*') ? 'bg-forest-800 text-white' : 'text-emerald-100/85 hover:bg-forest-900 hover:text-white' }}">
                            Alat Outdoor
                        </a>
                        <a href="{{ route('admin.penyewaan.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.penyewaan.*') ? 'bg-forest-800 text-white' : 'text-emerald-100/85 hover:bg-forest-900 hover:text-white' }}">
                            <span>Verifikasi & Sewa</span>
                            @if ($pendingVerifikasiCount > 0)
                                <span class="px-1.5 py-0.5 text-[11px] font-bold rounded-full bg-amber-500 text-forest-950">{{ $pendingVerifikasiCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.pengembalian.index') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.pengembalian.*') ? 'bg-forest-800 text-white' : 'text-emerald-100/85 hover:bg-forest-900 hover:text-white' }}">
                            Pengembalian
                        </a>
                    @else
                        <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('home') ? 'bg-forest-800 text-white' : 'text-emerald-100/85 hover:bg-forest-900 hover:text-white' }}">
                            Beranda
                        </a>
                        <a href="{{ route('katalog.index') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('katalog.*') ? 'bg-forest-800 text-white' : 'text-emerald-100/85 hover:bg-forest-900 hover:text-white' }}">
                            Katalog Alat
                        </a>
                        @if ($user && $user->isPelanggan())
                            <a href="{{ route('keranjang.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('keranjang.*') || request()->routeIs('checkout.*') ? 'bg-forest-800 text-white' : 'text-emerald-100/85 hover:bg-forest-900 hover:text-white' }}">
                                <span>Keranjang</span>
                                @if ($cartCount > 0)
                                    <span class="px-1.5 py-0.5 text-[11px] font-bold rounded-full bg-amber-500 text-forest-950">{{ $cartCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('penyewaan.index') }}" class="px-3 py-2 rounded-lg transition {{ request()->routeIs('penyewaan.*') || request()->routeIs('pembayaran.*') ? 'bg-forest-800 text-white' : 'text-emerald-100/85 hover:bg-forest-900 hover:text-white' }}">
                                Penyewaan Saya
                            </a>
                        @endif
                    @endif
                </nav>

                <div class="flex items-center gap-2">
                    @auth
                        <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-forest-900/90 border border-forest-800 text-xs">
                            <span class="inline-block w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span class="font-semibold text-white">{{ $user->nama }}</span>
                            <span class="px-1.5 py-0.5 rounded bg-forest-800 text-emerald-200 uppercase text-[10px] font-bold">{{ $user->role }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-600/90 hover:bg-rose-600 text-white transition">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg text-sm font-semibold text-emerald-100 hover:bg-forest-900 transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-lg text-sm font-bold bg-amber-500 hover:bg-amber-400 text-forest-950 transition shadow-sm">
                            Registrasi Akun
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Mobile Nav --}}
            <div class="flex md:hidden flex-wrap gap-1.5 pb-3 text-xs font-medium border-t border-forest-800/60 pt-2">
                @if ($user && $user->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="px-2.5 py-1.5 rounded bg-forest-900 text-emerald-100">Dashboard</a>
                    <a href="{{ route('admin.kategori.index') }}" class="px-2.5 py-1.5 rounded bg-forest-900 text-emerald-100">Kategori</a>
                    <a href="{{ route('admin.alat.index') }}" class="px-2.5 py-1.5 rounded bg-forest-900 text-emerald-100">Alat</a>
                    <a href="{{ route('admin.penyewaan.index') }}" class="px-2.5 py-1.5 rounded bg-forest-900 text-emerald-100">Penyewaan ({{ $pendingVerifikasiCount }})</a>
                    <a href="{{ route('admin.pengembalian.index') }}" class="px-2.5 py-1.5 rounded bg-forest-900 text-emerald-100">Pengembalian</a>
                @else
                    <a href="{{ route('home') }}" class="px-2.5 py-1.5 rounded bg-forest-900 text-emerald-100">Beranda</a>
                    <a href="{{ route('katalog.index') }}" class="px-2.5 py-1.5 rounded bg-forest-900 text-emerald-100">Katalog</a>
                    @if ($user && $user->isPelanggan())
                        <a href="{{ route('keranjang.index') }}" class="px-2.5 py-1.5 rounded bg-forest-900 text-emerald-100">Keranjang ({{ $cartCount }})</a>
                        <a href="{{ route('penyewaan.index') }}" class="px-2.5 py-1.5 rounded bg-forest-900 text-emerald-100">Penyewaan Saya</a>
                    @endif
                @endif
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if (session('success') || session('error') || $errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-5 space-y-2">
                @if (session('success'))
                    <div class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-medium shadow-sm">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="flex items-center gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm font-medium shadow-sm">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm shadow-sm">
                        <div class="font-semibold mb-1">Periksa kembali input Anda:</div>
                        <ul class="list-disc list-inside space-y-0.5">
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

    <footer class="mt-12 bg-forest-950 text-emerald-100/80 border-t border-forest-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm">
            <div class="flex items-center gap-2">
                <span class="font-bold text-white">RioRentalOutdoor</span>
                <span class="text-emerald-400/70">•</span>
                <span>Sistem Toko Online Penyewaan Alat Outdoor</span>
            </div>
            <div class="text-xs text-emerald-200/70">
                Terhubung langsung dengan MySQL <code class="px-1.5 py-0.5 rounded bg-forest-900 text-amber-300">toko_online</code>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
