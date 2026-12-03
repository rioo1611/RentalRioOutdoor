<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RioRentalOutdoor') — Sewa Alat Outdoor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen flex flex-col bg-[#F7F6F2] text-stone-800 font-sans antialiased">
    @php
        $user = auth()->user();
        $cartCount = $user && $user->isPelanggan() ? array_sum(session('cart', [])) : 0;
        $pendingVerifikasiCount = $user && $user->isAdmin()
            ? \App\Models\Penyewaan::where('status_sewa', 'Menunggu Verifikasi')->count()
            : 0;
    @endphp

    <header class="sticky top-0 z-40 bg-white border-b border-stone-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ $user && $user->isAdmin() ? route('admin.dashboard') : route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-stone-900 text-white">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 20h18L12 4 3 20z"/>
                            <path d="M9.5 20L12 14l2.5 6"/>
                        </svg>
                    </span>
                    <span class="font-bold tracking-tight text-stone-900 text-base">RioRentalOutdoor</span>
                </a>

                <nav class="hidden md:flex items-center gap-1 text-sm">
                    @if ($user && $user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-stone-100 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.kategori.index') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.kategori.*') ? 'bg-stone-100 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Kategori
                        </a>
                        <a href="{{ route('admin.alat.index') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.alat.*') ? 'bg-stone-100 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Alat Outdoor
                        </a>
                        <a href="{{ route('admin.penyewaan.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.penyewaan.*') ? 'bg-stone-100 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            <span>Penyewaan</span>
                            @if ($pendingVerifikasiCount > 0)
                                <span class="px-1.5 py-0.5 text-[11px] font-semibold rounded-full bg-amber-100 text-amber-800 border border-amber-200">{{ $pendingVerifikasiCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.pengembalian.index') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('admin.pengembalian.*') ? 'bg-stone-100 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Pengembalian
                        </a>
                    @else
                        <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('home') ? 'bg-stone-100 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Beranda
                        </a>
                        <a href="{{ route('katalog.index') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('katalog.*') ? 'bg-stone-100 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                            Katalog Alat
                        </a>
                        @if ($user && $user->isPelanggan())
                            <a href="{{ route('keranjang.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition {{ request()->routeIs('keranjang.*') || request()->routeIs('checkout.*') ? 'bg-stone-100 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                                <span>Keranjang</span>
                                @if ($cartCount > 0)
                                    <span class="px-1.5 py-0.5 text-[11px] font-semibold rounded-full bg-stone-900 text-white">{{ $cartCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('penyewaan.index') }}" class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('penyewaan.*') || request()->routeIs('pembayaran.*') ? 'bg-stone-100 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-50' }}">
                                Penyewaan Saya
                            </a>
                        @endif
                    @endif
                </nav>

                <div class="flex items-center gap-2">
                    @auth
                        <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-stone-100 text-xs font-medium text-stone-700">
                            <span>{{ $user->nama }}</span>
                            <span class="text-stone-400">•</span>
                            <span class="capitalize text-stone-500">{{ $user->role }}</span>
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-medium text-stone-600 border border-stone-200 hover:border-red-200 hover:bg-red-50 hover:text-red-700 transition">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg text-sm font-medium text-stone-700 hover:bg-stone-100 transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-lg text-sm font-medium bg-stone-900 hover:bg-stone-800 text-white transition">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>

            <div class="flex md:hidden flex-wrap gap-1.5 pb-3 text-xs font-medium border-t border-stone-100 pt-2">
                @if ($user && $user->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="px-2.5 py-1 rounded bg-stone-100 text-stone-800">Dashboard</a>
                    <a href="{{ route('admin.kategori.index') }}" class="px-2.5 py-1 rounded bg-stone-100 text-stone-800">Kategori</a>
                    <a href="{{ route('admin.alat.index') }}" class="px-2.5 py-1 rounded bg-stone-100 text-stone-800">Alat</a>
                    <a href="{{ route('admin.penyewaan.index') }}" class="px-2.5 py-1 rounded bg-stone-100 text-stone-800">Penyewaan ({{ $pendingVerifikasiCount }})</a>
                    <a href="{{ route('admin.pengembalian.index') }}" class="px-2.5 py-1 rounded bg-stone-100 text-stone-800">Pengembalian</a>
                @else
                    <a href="{{ route('home') }}" class="px-2.5 py-1 rounded bg-stone-100 text-stone-800">Beranda</a>
                    <a href="{{ route('katalog.index') }}" class="px-2.5 py-1 rounded bg-stone-100 text-stone-800">Katalog</a>
                    @if ($user && $user->isPelanggan())
                        <a href="{{ route('keranjang.index') }}" class="px-2.5 py-1 rounded bg-stone-100 text-stone-800">Keranjang ({{ $cartCount }})</a>
                        <a href="{{ route('penyewaan.index') }}" class="px-2.5 py-1 rounded bg-stone-100 text-stone-800">Penyewaan Saya</a>
                    @endif
                @endif
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if (session('success') || session('error') || $errors->any())
            <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-5 space-y-2">
                @if (session('success'))
                    <div class="p-3.5 rounded-xl bg-[#EEF4F0] border border-[#D1E0D7] text-[#264233] text-sm font-medium">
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

    <footer class="mt-16 bg-white border-t border-stone-200 text-stone-500">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <span class="font-semibold text-stone-800">RioRentalOutdoor — Penyewaan Peralatan Outdoor &amp; Pendakian</span>
            <span>Buka Setiap Hari 08.00 – 21.00 WIB</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
