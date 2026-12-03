@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="bg-[#EFECE6] border-b border-stone-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 lg:py-16 grid lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">RioRentalOutdoor • {{ $totalTersedia }} dari {{ $totalAlat }} alat siap disewa</p>
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-stone-900 leading-tight">
                Sewa Perlengkapan Gunung &amp; Camping Siap Pakai
            </h1>
            <p class="text-stone-600 text-base max-w-xl leading-relaxed">
                Cek ketersediaan stok alat, atur jadwal sewa, unggah jaminan KTP serta bukti transfer secara online, dan ambil perlengkapan Anda langsung di toko.
            </p>

            <form action="{{ route('katalog.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5 max-w-xl pt-1">
                <input type="text" name="search" placeholder="Cari tenda, carrier, kompor..."
                    class="flex-1 px-4 py-2.5 rounded-lg bg-white border border-stone-300 text-sm text-stone-900 focus:border-stone-700 outline-none">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium transition">
                    Cari di Katalog
                </button>
            </form>

            @guest
                <div class="flex items-center gap-4 pt-1 text-sm">
                    <a href="{{ route('register') }}" class="font-semibold text-stone-900 underline underline-offset-4 hover:text-stone-600">Registrasi Akun Pelanggan</a>
                    <span class="text-stone-300">|</span>
                    <a href="{{ route('login') }}" class="font-medium text-stone-600 hover:text-stone-900">Sudah punya akun? Login</a>
                </div>
            @endguest
        </div>

        <div class="lg:col-span-5">
            <div class="bg-white border border-stone-200 rounded-xl p-6 space-y-4">
                <h2 class="text-sm font-bold text-stone-900 border-b border-stone-100 pb-3">Prosedur Penyewaan</h2>
                <ol class="space-y-3 text-sm">
                    @foreach([
                        ['1', 'Registrasi / Login Akun', 'Masuk sebagai pelanggan sebelum memesan alat.'],
                        ['2', 'Pilih Alat & Tanggal Sewa', 'Cek stok tersedia lalu tambahkan ke keranjang.'],
                        ['3', 'Checkout & Jaminan KTP', 'Unggah foto KTP yang jelas sebagai jaminan.'],
                        ['4', 'Bayar & Verifikasi Admin', 'Upload bukti transfer untuk diperiksa admin.'],
                        ['5', 'Ambil & Kembalikan Alat', 'Pengembalian dicek kondisi dan ketepatan waktu.'],
                    ] as [$no, $judul, $ket])
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-md bg-stone-100 border border-stone-200 text-stone-700 font-semibold text-xs flex items-center justify-center shrink-0 mt-0.5">{{ $no }}</span>
                            <div>
                                <p class="font-semibold text-stone-900 leading-snug">{{ $judul }}</p>
                                <p class="text-xs text-stone-500 mt-0.5">{{ $ket }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 mt-12">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-bold text-stone-900">Kategori Alat</h2>
        <a href="{{ route('katalog.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">Lihat semua &rarr;</a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
        @foreach($kategoriList as $kat)
            <a href="{{ route('katalog.index', ['kategori' => $kat->id_kategori]) }}" class="bg-white border border-stone-200 hover:border-stone-400 rounded-xl p-4 flex items-center gap-3 transition">
                <x-gear-icon :kategori="$kat->nama_kategori" class="w-10 h-10 rounded-lg" />
                <div class="min-w-0">
                    <h3 class="font-semibold text-stone-900 text-sm truncate">{{ $kat->nama_kategori }}</h3>
                    <p class="text-xs text-stone-500">{{ $kat->alat_outdoor_count }} item</p>
                </div>
            </a>
        @endforeach
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 mt-12">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-lg font-bold text-stone-900">Daftar Alat Outdoor</h2>
            <p class="text-xs text-stone-500">Tarif sewa dihitung per hari</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="px-3.5 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-stone-800 text-xs font-semibold transition">
            Buka Katalog Lengkap
        </a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($alatUnggulan as $alat)
            <div class="bg-white border border-stone-200 rounded-xl p-5 flex flex-col justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <x-gear-icon :kategori="$alat->kategori->nama_kategori ?? ''" />
                    <div class="min-w-0 flex-1">
                        <span class="text-xs text-stone-500">{{ $alat->kategori->nama_kategori ?? '-' }}</span>
                        <h3 class="font-semibold text-stone-900 text-sm leading-snug mt-0.5">{{ $alat->nama_alat }}</h3>
                        <div class="mt-2 flex items-center gap-2">
                            <x-status-badge :status="$alat->status" />
                            <span class="text-xs text-stone-500">Stok: {{ $alat->stok }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-stone-100 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] text-stone-400 block">Tarif Sewa</span>
                        <span class="text-base font-bold text-stone-900">Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}<span class="text-xs font-normal text-stone-500">/hari</span></span>
                    </div>
                    <a href="{{ route('katalog.index', ['kategori' => $alat->id_kategori]) }}" class="px-3.5 py-1.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-xs font-medium transition">
                        Sewa Alat
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
