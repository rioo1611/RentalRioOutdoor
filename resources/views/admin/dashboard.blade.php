@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Dashboard Admin — RioRentalOutdoor</h1>
            <p class="text-sm text-slate-500">Kelola alat, kategori, verifikasi KTP & pembayaran, serta pengembalian alat.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.alat.create') }}" class="px-4 py-2 rounded-xl bg-forest-800 hover:bg-forest-900 text-white text-xs font-bold shadow-sm transition">+ Tambah Alat</a>
            <a href="{{ route('admin.penyewaan.index', ['status' => 'Menunggu Verifikasi']) }}" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-forest-950 text-xs font-extrabold shadow-sm transition">
                Verifikasi ({{ $stats['perlu_verifikasi'] }})
            </a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-stone-200 rounded-2xl p-5 shadow-sm">
            <span class="text-xs font-bold text-slate-500">Total Alat Outdoor</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_alat'] }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $stats['total_stok'] }} unit stok • {{ $stats['total_kategori'] }} kategori</p>
        </div>

        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 shadow-sm">
            <span class="text-xs font-bold text-amber-800">Perlu Verifikasi</span>
            <p class="text-2xl font-extrabold text-amber-900 mt-1">{{ $stats['perlu_verifikasi'] }}</p>
            <p class="text-xs text-amber-700 mt-1">Cek bukti bayar & jaminan KTP</p>
        </div>

        <div class="bg-indigo-50 border border-indigo-200 rounded-2xl p-5 shadow-sm">
            <span class="text-xs font-bold text-indigo-800">Sedang Disewa / Siap Diambil</span>
            <p class="text-2xl font-extrabold text-indigo-900 mt-1">{{ $stats['sedang_disewa'] + $stats['siap_diambil'] }}</p>
            <p class="text-xs text-indigo-700 mt-1">{{ $stats['sedang_disewa'] }} aktif • {{ $stats['siap_diambil'] }} siap diambil</p>
        </div>

        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 shadow-sm">
            <span class="text-xs font-bold text-emerald-800">Total Pendapatan</span>
            <p class="text-2xl font-extrabold text-emerald-900 mt-1">Rp {{ number_format($stats['pendapatan_sewa'] + $stats['total_denda'], 0, ',', '.') }}</p>
            <p class="text-xs text-emerald-700 mt-1">Sewa + Denda (Rp {{ number_format($stats['total_denda'], 0, ',', '.') }})</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white border border-stone-200 rounded-2xl p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h2 class="font-extrabold text-slate-900">Antrean Verifikasi Bayar & KTP</h2>
                <a href="{{ route('admin.penyewaan.index', ['status' => 'Menunggu Verifikasi']) }}" class="text-xs font-bold text-forest-700 hover:underline">Lihat Semua</a>
            </div>

            @if($perluVerifikasi->isEmpty())
                <p class="text-sm text-slate-500 py-4 text-center">Tidak ada pesanan yang menunggu verifikasi.</p>
            @else
                <div class="space-y-3">
                    @foreach($perluVerifikasi as $sewa)
                        <div class="p-4 rounded-xl bg-stone-50 border border-stone-200 flex items-center justify-between gap-4">
                            <div>
                                <p class="font-bold text-slate-900 text-sm">#{{ $sewa->id_sewa }} — {{ $sewa->user->nama ?? '-' }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ $sewa->tgl_sewa->format('d M') }}–{{ $sewa->tgl_kembali->format('d M Y') }} •
                                    Rp {{ number_format($sewa->total_harga, 0, ',', '.') }} ({{ $sewa->pembayaran->metode_bayar ?? '-' }})
                                </p>
                            </div>
                            <a href="{{ route('admin.penyewaan.show', $sewa->id_sewa) }}" class="px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-forest-950 text-xs font-extrabold shrink-0 transition">
                                Verifikasi
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white border border-stone-200 rounded-2xl p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h2 class="font-extrabold text-slate-900">Pengambilan & Sewa Berjalan</h2>
                <a href="{{ route('admin.penyewaan.index') }}" class="text-xs font-bold text-forest-700 hover:underline">Semua Penyewaan</a>
            </div>

            @if($sedangDisewa->isEmpty())
                <p class="text-sm text-slate-500 py-4 text-center">Tidak ada penyewaan aktif saat ini.</p>
            @else
                <div class="space-y-3">
                    @foreach($sedangDisewa as $sewa)
                        <div class="p-4 rounded-xl bg-stone-50 border border-stone-200 flex items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-slate-900 text-sm">#{{ $sewa->id_sewa }} — {{ $sewa->user->nama ?? '-' }}</span>
                                    <x-status-badge :status="$sewa->status_sewa" />
                                </div>
                                <p class="text-xs text-slate-500 mt-0.5">Batas kembali: <strong>{{ $sewa->tgl_kembali->format('d M Y') }}</strong></p>
                            </div>
                            <a href="{{ route('admin.penyewaan.show', $sewa->id_sewa) }}" class="px-3.5 py-2 rounded-xl bg-forest-800 hover:bg-forest-900 text-white text-xs font-bold shrink-0 transition">
                                Proses
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
