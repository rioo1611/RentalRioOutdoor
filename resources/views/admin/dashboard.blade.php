@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Dashboard Admin</h1>
            <p class="text-sm text-slate-500">Ringkasan inventaris alat, verifikasi pesanan, dan penyewaan berjalan.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.alat.create') }}" class="px-4 py-2 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm transition">
                + Tambah Alat
            </a>
            <a href="{{ route('admin.penyewaan.index', ['status' => 'Menunggu Verifikasi']) }}" class="px-4 py-2 rounded-full border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 text-xs font-bold transition">
                Antrean Verifikasi ({{ $stats['perlu_verifikasi'] }})
            </a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <span class="text-xs font-semibold text-slate-500">Total Alat Outdoor</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_alat'] }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $stats['total_stok'] }} unit stok • {{ $stats['total_kategori'] }} kategori</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <span class="text-xs font-semibold text-slate-500">Perlu Verifikasi</span>
            <p class="text-2xl font-extrabold text-orange-600 mt-1">{{ $stats['perlu_verifikasi'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Cek bukti bayar &amp; jaminan KTP</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <span class="text-xs font-semibold text-slate-500">Sedang Disewa / Siap Diambil</span>
            <p class="text-2xl font-extrabold text-blue-600 mt-1">{{ $stats['sedang_disewa'] + $stats['siap_diambil'] }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $stats['sedang_disewa'] }} aktif • {{ $stats['siap_diambil'] }} siap diambil</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
            <span class="text-xs font-semibold text-slate-500">Total Pendapatan</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">Rp {{ number_format($stats['pendapatan_sewa'] + $stats['total_denda'], 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">Termasuk denda Rp {{ number_format($stats['total_denda'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4 shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="font-extrabold text-slate-900 text-base">Antrean Verifikasi Bayar &amp; KTP</h2>
                <a href="{{ route('admin.penyewaan.index', ['status' => 'Menunggu Verifikasi']) }}" class="text-xs font-bold text-blue-600 hover:underline">Lihat Semua</a>
            </div>

            @if($perluVerifikasi->isEmpty())
                <p class="text-sm text-slate-500 py-4 text-center">Tidak ada pesanan yang menunggu verifikasi.</p>
            @else
                <div class="space-y-2.5">
                    @foreach($perluVerifikasi as $sewa)
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-4">
                            <div>
                                <p class="font-bold text-slate-900 text-sm">#{{ $sewa->id_sewa }} — {{ $sewa->user->nama ?? '-' }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ $sewa->tgl_sewa->format('d M') }}–{{ $sewa->tgl_kembali->format('d M Y') }} •
                                    Rp {{ number_format($sewa->total_harga, 0, ',', '.') }} ({{ $sewa->pembayaran->metode_bayar ?? '-' }})
                                </p>
                            </div>
                            <a href="{{ route('admin.penyewaan.show', $sewa->id_sewa) }}" class="px-3.5 py-1.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shrink-0 transition">
                                Periksa
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4 shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="font-extrabold text-slate-900 text-base">Pengambilan &amp; Sewa Berjalan</h2>
                <a href="{{ route('admin.penyewaan.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Semua Penyewaan</a>
            </div>

            @if($sedangDisewa->isEmpty())
                <p class="text-sm text-slate-500 py-4 text-center">Tidak ada penyewaan aktif saat ini.</p>
            @else
                <div class="space-y-2.5">
                    @foreach($sedangDisewa as $sewa)
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-slate-900 text-sm">#{{ $sewa->id_sewa }} — {{ $sewa->user->nama ?? '-' }}</span>
                                    <x-status-badge :status="$sewa->status_sewa" />
                                </div>
                                <p class="text-xs text-slate-500 mt-0.5">Batas kembali: <strong class="text-slate-700">{{ $sewa->tgl_kembali->format('d M Y') }}</strong></p>
                            </div>
                            <a href="{{ route('admin.penyewaan.show', $sewa->id_sewa) }}" class="px-3.5 py-1.5 rounded-full border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold shrink-0 transition">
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
