@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
{{-- HERO SECTION (Travelora-inspired outdoor composition) --}}
<section class="relative overflow-hidden bg-slate-900">
    <img src="{{ asset('images/hero-outdoor.jpg') }}" alt="Perlengkapan Pendakian RioRentalOutdoor"
        class="absolute inset-0 w-full h-full object-cover object-right">
    <div class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/80 to-white/10"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 pt-12 pb-24 lg:pt-16 lg:pb-28 grid lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-5">
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.12]">
                Jelajahi Alam,<br>
                Sewa Alat <span class="text-orange-500 italic">Siap Pakai</span>
            </h1>
            <p class="text-slate-600 text-base sm:text-lg max-w-xl leading-relaxed">
                Temukan tenda waterproof, carrier gunung, sleeping bag, hingga alat masak outdoor terawat dengan harga sewa harian yang jelas.
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a href="{{ route('katalog.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-600/20 transition">
                    Lihat Katalog Alat &rarr;
                </a>
                <a href="#cara-sewa" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white hover:bg-slate-50 border border-slate-200 text-slate-800 font-bold text-sm shadow-sm transition">
                    Cara Sewa
                </a>
            </div>

            <div class="pt-2 flex items-center gap-3 text-xs font-semibold text-slate-600">
                <div class="flex -space-x-2">
                    <span class="w-7 h-7 rounded-full bg-blue-600 text-white flex items-center justify-center ring-2 ring-white text-[10px] font-bold">RS</span>
                    <span class="w-7 h-7 rounded-full bg-orange-500 text-white flex items-center justify-center ring-2 ring-white text-[10px] font-bold">SN</span>
                    <span class="w-7 h-7 rounded-full bg-slate-800 text-white flex items-center justify-center ring-2 ring-white text-[10px] font-bold">AP</span>
                </div>
                <span>{{ $totalTersedia }}/{{ $totalAlat }} perlengkapan tersedia siap disewa hari ini</span>
            </div>
        </div>

        <div class="hidden lg:flex lg:col-span-5 justify-end items-end h-full pt-28">
            <div class="bg-white/95 backdrop-blur rounded-2xl p-4 shadow-xl border border-white max-w-[210px] text-center space-y-1">
                <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-orange-600 bg-orange-50 px-2.5 py-0.5 rounded-full">Tarif Harian Hemat</span>
                <p class="text-xs text-slate-500 pt-1">Sewa mulai dari</p>
                <p class="text-2xl font-extrabold text-blue-600">Rp 8.000<span class="text-xs font-semibold text-slate-500">/hr</span></p>
                <p class="text-[11px] text-slate-500">Untuk semua perlengkapan</p>
            </div>
        </div>
    </div>
</section>

{{-- OVERLAPPING SEARCH & RENTAL DATE WIDGET --}}
<section class="relative z-20 max-w-6xl mx-auto px-4 sm:px-6 -mt-14">
    <form action="{{ route('katalog.index') }}" method="GET" class="bg-white rounded-2xl shadow-xl border border-slate-100 p-4 sm:p-5 space-y-4">
        <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 pb-3 text-xs font-bold">
            <a href="{{ route('katalog.index') }}" class="px-3.5 py-1.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                Semua Alat
            </a>
            @foreach($kategoriList->take(4) as $kat)
                <a href="{{ route('katalog.index', ['kategori' => $kat->id_kategori]) }}" class="px-3.5 py-1.5 rounded-full text-slate-600 hover:bg-slate-100 transition">
                    {{ $kat->nama_kategori }}
                </a>
            @endforeach
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-4">
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1">Cari Perlengkapan</label>
                <input type="text" name="search" placeholder="Contoh: Tenda Dome, Carrier 60L..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-600 outline-none text-sm font-medium">
            </div>

            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1">Kategori</label>
                <select name="kategori" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-600 outline-none text-sm font-medium">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1">Tgl Sewa</label>
                <input type="date" name="tgl_sewa" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}"
                    class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-600 outline-none text-sm font-medium">
            </div>

            <div class="lg:col-span-2">
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1">Tgl Kembali</label>
                <input type="date" name="tgl_kembali" value="{{ date('Y-m-d', strtotime('+2 days')) }}" min="{{ date('Y-m-d') }}"
                    class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-blue-600 outline-none text-sm font-medium">
            </div>

            <div class="lg:col-span-1">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-sm transition">
                    Cari
                </button>
            </div>
        </div>
    </form>
</section>

{{-- KATEGORI POPULER (Portrait Photo Cards like Travelora) --}}
<section id="kategori" class="max-w-7xl mx-auto px-4 sm:px-6 mt-14">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Kategori Populer</h2>
            <p class="text-sm text-slate-500 mt-0.5">Pilih jenis perlengkapan outdoor sesuai kebutuhan perjalananmu</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="text-sm font-bold text-blue-600 hover:text-blue-700">Lihat Semua &rarr;</a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        @foreach($kategoriList as $kat)
            <a href="{{ route('katalog.index', ['kategori' => $kat->id_kategori]) }}"
                class="group relative aspect-[3/4] rounded-2xl overflow-hidden shadow-sm border border-slate-200 block">
                <img src="{{ $kat->gambarUrl() }}" alt="{{ $kat->nama_kategori }}"
                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/25 to-transparent"></div>
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-orange-500 text-white shadow-sm">
                    {{ $kat->alat_outdoor_count }} Alat
                </span>
                <div class="absolute bottom-3.5 left-3.5 right-3.5 text-white">
                    <h3 class="font-bold text-base leading-snug">{{ $kat->nama_kategori }}</h3>
                    <p class="text-xs text-slate-200 mt-0.5">
                        Mulai Rp {{ number_format($kat->alat_outdoor_min_harga_per_hari ?? 10000, 0, ',', '.') }}/hari
                    </p>
                </div>
            </a>
        @endforeach
    </div>
</section>

{{-- ALAT PILIHAN MINGGU INI (Split Banner + Cards like Travelora "Top Deals") --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 mt-14">
    <div class="grid lg:grid-cols-12 gap-5 items-stretch">
        <div class="lg:col-span-4 relative rounded-2xl overflow-hidden bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-950 text-white p-7 flex flex-col justify-between min-h-[280px] shadow-md">
            <img src="{{ asset('images/promo-outdoor.jpg') }}" alt="Camp Outdoor" class="absolute inset-0 w-full h-full object-cover opacity-25 mix-blend-luminosity">
            <div class="relative space-y-3">
                <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-xs font-bold text-blue-100">Perlengkapan Unggulan</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold leading-tight">Siap Mendaki Minggu Ini?</h2>
                <p class="text-sm text-blue-100 leading-relaxed">
                    Booking alat lebih awal dengan jaminan KTP &amp; verifikasi cepat sebelum berangkat ke gunung.
                </p>
            </div>
            <div class="relative pt-6">
                <a href="{{ route('katalog.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white hover:bg-slate-100 text-slate-900 font-bold text-xs shadow transition">
                    Cek Ketersediaan &rarr;
                </a>
            </div>
        </div>

        <div class="lg:col-span-8 grid sm:grid-cols-3 gap-4">
            @foreach($alatUnggulan as $alat)
                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm flex flex-col justify-between group">
                    <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
                        <img src="{{ $alat->gambarUrl() }}" alt="{{ $alat->nama_alat }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-600 text-white shadow-sm">
                            {{ $alat->kategori->nama_kategori ?? 'Outdoor' }}
                        </span>
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm leading-snug">{{ $alat->nama_alat }}</h3>
                            <p class="text-xs text-slate-500 mt-1">Stok siap: <strong class="text-slate-700">{{ $alat->stok }} unit</strong></p>
                        </div>
                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-400 block">Tarif Sewa</span>
                                <span class="text-base font-extrabold text-slate-900">Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}<span class="text-xs font-normal text-slate-500">/hr</span></span>
                            </div>
                            <a href="{{ route('katalog.index', ['kategori' => $alat->id_kategori]) }}" class="text-xs font-bold text-blue-600 hover:text-blue-700">
                                Detail &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- TRUST BAR (5 Clean Features) --}}
<section id="cara-sewa" class="max-w-7xl mx-auto px-4 sm:px-6 mt-12">
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
        @foreach([
            ['1. Pilih Alat & Tanggal', 'Cek stok langsung di katalog', 'bg-amber-50 text-amber-600'],
            ['2. Tambah Keranjang', 'Hitung otomatis durasi sewa', 'bg-sky-50 text-sky-600'],
            ['3. Upload Jaminan KTP', 'Checkout mudah & aman', 'bg-rose-50 text-rose-600'],
            ['4. Bayar & Verifikasi', 'Admin cek bukti & KTP', 'bg-blue-50 text-blue-600'],
            ['5. Ambil & Kembalikan', 'Stok pulih setelah kembali', 'bg-indigo-50 text-indigo-600'],
        ] as [$title, $desc, $badgeClass])
            <div class="bg-white border border-slate-200 rounded-xl p-4 flex items-center gap-3 shadow-xs">
                <span class="w-10 h-10 rounded-full {{ $badgeClass }} flex items-center justify-center shrink-0 font-extrabold text-sm">
                    {{ substr($title, 0, 1) }}
                </span>
                <div>
                    <h3 class="font-bold text-slate-900 text-xs">{{ substr($title, 3) }}</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $desc }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- DAFTAR ALAT LENGKAP PREVIEW --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 mt-14">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Koleksi Perlengkapan Outdoor</h2>
            <p class="text-sm text-slate-500 mt-0.5">Foto produk tersimpan rapi dan dapat diperbarui kapan saja</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="px-4 py-2 rounded-full border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 text-xs font-bold transition">
            Buka Katalog Lengkap
        </a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($alatKatalogPreview as $alat)
            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm flex flex-col justify-between group">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                    <img src="{{ $alat->gambarUrl() }}" alt="{{ $alat->nama_alat }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute top-3 right-3">
                        <x-status-badge :status="$alat->status" />
                    </div>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                    <div>
                        <span class="text-xs font-semibold text-blue-600">{{ $alat->kategori->nama_kategori ?? '-' }}</span>
                        <h3 class="font-bold text-slate-900 text-base mt-0.5 leading-snug">{{ $alat->nama_alat }}</h3>
                        <p class="text-xs text-slate-500 mt-1">Ketersediaan stok: <strong>{{ $alat->stok }} unit</strong></p>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-slate-400 block">Tarif Sewa</span>
                            <span class="text-lg font-extrabold text-slate-900">Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}<span class="text-xs font-normal text-slate-500">/hari</span></span>
                        </div>
                        <a href="{{ route('katalog.index', ['kategori' => $alat->id_kategori]) }}" class="px-4 py-2 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition">
                            Sewa Alat
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- TESTIMONI & CTA CARD (Bottom Section like Travelora) --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 mt-14">
    <div class="grid lg:grid-cols-12 gap-5 items-stretch">
        <div class="lg:col-span-8 space-y-4">
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Kata Para Pendaki</h2>
            <div class="grid sm:grid-cols-3 gap-4">
                @foreach([
                    ['Raka Pratama', 'Tenda dome 4P bersih dan waterproof saat hujan di Prau. Proses verifikasi KTP juga cepat.', 'RP'],
                    ['Dina Lestari', 'Carrier 60L dan sleeping bag hangat banget. Booking dari rumah lalu tinggal ambil di basecamp.', 'DL'],
                    ['Bagas Wibowo', 'Stok di web akurat sama yang di toko, harga jelas per hari tanpa biaya tersembunyi.', 'BW'],
                ] as [$nama, $quote, $init])
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 flex flex-col justify-between gap-4 shadow-xs">
                        <p class="text-xs text-slate-600 leading-relaxed">&ldquo;{{ $quote }}&rdquo;</p>
                        <div class="flex items-center gap-2.5 pt-2 border-t border-slate-100">
                            <span class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center">{{ $init }}</span>
                            <div>
                                <p class="font-bold text-slate-900 text-xs">{{ $nama }}</p>
                                <p class="text-[11px] text-amber-500">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-4 relative rounded-2xl overflow-hidden bg-blue-700 text-white p-6 flex flex-col justify-between shadow-md">
            <img src="{{ asset('images/promo-outdoor.jpg') }}" alt="Mulai Sewa" class="absolute inset-0 w-full h-full object-cover opacity-30">
            <div class="relative space-y-2">
                <h3 class="text-xl font-extrabold leading-snug">Siap Berangkat ke Gunung?</h3>
                <p class="text-xs text-blue-100 leading-relaxed">Daftar akun pelanggan sekarang dan pesan perlengkapan pendakian sebelum kehabisan stok.</p>
            </div>
            <div class="relative pt-5 flex flex-wrap gap-2">
                @auth
                    <a href="{{ route('katalog.index') }}" class="px-5 py-2.5 rounded-full bg-white text-slate-900 font-bold text-xs hover:bg-slate-100 transition">
                        Mulai Pilih Alat &rarr;
                    </a>
                @else
                    <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-white text-slate-900 font-bold text-xs hover:bg-slate-100 transition">
                        Registrasi Akun
                    </a>
                    <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-full bg-blue-600/80 border border-white/30 text-white font-bold text-xs hover:bg-blue-600 transition">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </div>
</section>
@endsection
