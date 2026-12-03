@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-forest-950 via-forest-900 to-emerald-950 text-white">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 20%, #fbbf24 1px, transparent 1px); background-size: 32px 32px;"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 relative grid lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-6">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/20 border border-amber-400/30 text-amber-300 text-xs font-bold tracking-wide uppercase">
                Sistem Toko Online • RioRentalOutdoor
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                Sewa Alat Pendakian & Camping <span class="text-amber-400">Tanpa Ribet</span>
            </h1>
            <p class="text-stone-300 text-base sm:text-lg max-w-2xl leading-relaxed">
                Pilih perlengkapan outdoor berkualitas langsung dari katalog, tentukan tanggal sewa, unggah jaminan KTP & bukti bayar, lalu ambil alat siap pakai di basecamp kami.
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('katalog.index') }}" class="px-6 py-3.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-forest-950 font-extrabold text-sm shadow-lg shadow-amber-500/20 transition">
                    Lihat Katalog Alat Outdoor
                </a>
                @guest
                    <a href="{{ route('register') }}" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-sm transition">
                        Registrasi Akun
                    </a>
                    <a href="{{ route('login') }}" class="px-6 py-3.5 rounded-xl bg-forest-800/80 hover:bg-forest-700 border border-forest-600 text-white font-bold text-sm transition">
                        Login
                    </a>
                @endguest
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-white/10 backdrop-blur border border-white/15 rounded-3xl p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-white/10 pb-3">
                    <span class="text-sm font-bold text-amber-300">Alur Sewa RioRentalOutdoor</span>
                    <span class="text-xs text-stone-300">{{ $totalTersedia }}/{{ $totalAlat }} alat ready</span>
                </div>
                <ol class="space-y-3 text-sm">
                    @foreach([
                        ['1', 'Registrasi / Login Akun', 'Masuk sebagai pelanggan untuk menyewa alat'],
                        ['2', 'Pilih Alat & Tanggal Sewa', 'Cek stok real-time & masukkan ke keranjang'],
                        ['3', 'Checkout & Upload KTP', 'Unggah foto KTP sebagai jaminan resmi'],
                        ['4', 'Bayar & Verifikasi Admin', 'Upload bukti transfer, tunggu persetujuan'],
                        ['5', 'Ambil & Kembalikan Alat', 'Cek kondisi saat kembali & stok otomatis pulih'],
                    ] as [$no, $judul, $ket])
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-amber-400 text-forest-950 font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5">{{ $no }}</span>
                            <div>
                                <p class="font-bold text-white leading-snug">{{ $judul }}</p>
                                <p class="text-xs text-stone-300">{{ $ket }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900">Kategori Perlengkapan</h2>
            <p class="text-sm text-slate-500">Pilih kategori sesuai kebutuhan ekspedisi Anda</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="text-sm font-bold text-forest-800 hover:underline">Semua Katalog &rarr;</a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        @foreach($kategoriList as $kat)
            <a href="{{ route('katalog.index', ['kategori' => $kat->id_kategori]) }}" class="bg-white border border-stone-200 hover:border-forest-600 rounded-2xl p-4 flex flex-col justify-between gap-3 shadow-sm hover:shadow transition group">
                <x-gear-icon :kategori="$kat->nama_kategori" class="w-11 h-11 rounded-xl" />
                <div>
                    <h3 class="font-bold text-slate-900 text-sm group-hover:text-forest-800">{{ $kat->nama_kategori }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $kat->alat_outdoor_count }} jenis alat</p>
                </div>
            </a>
        @endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900">Alat Outdoor Siap Sewa</h2>
            <p class="text-sm text-slate-500">Harga transparan per hari dengan pemantauan stok langsung dari MySQL</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="px-4 py-2 rounded-xl bg-forest-800 text-white text-xs font-bold hover:bg-forest-900 transition">Buka Katalog Lengkap</a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($alatUnggulan as $alat)
            <div class="bg-white border border-stone-200 rounded-2xl p-5 shadow-sm flex flex-col justify-between gap-4">
                <div class="flex items-start gap-4">
                    <x-gear-icon :kategori="$alat->kategori->nama_kategori ?? ''" />
                    <div class="min-w-0 flex-1">
                        <span class="text-xs font-bold text-forest-700">{{ $alat->kategori->nama_kategori ?? '-' }}</span>
                        <h3 class="font-extrabold text-slate-900 text-base leading-snug mt-0.5">{{ $alat->nama_alat }}</h3>
                        <div class="mt-2 flex items-center gap-2">
                            <x-status-badge :status="$alat->status" />
                            <span class="text-xs font-semibold text-slate-500">Stok: {{ $alat->stok }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-stone-100 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-400 block">Tarif Sewa</span>
                        <span class="text-lg font-extrabold text-forest-900">Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}<span class="text-xs font-medium text-slate-500">/hari</span></span>
                    </div>
                    <a href="{{ route('katalog.index', ['kategori' => $alat->id_kategori]) }}" class="px-4 py-2 rounded-xl bg-stone-100 hover:bg-forest-800 hover:text-white text-slate-800 text-xs font-bold transition">
                        Sewa Alat
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
