@extends('layouts.app')

@section('title', 'Riwayat Penyewaan Saya')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Penyewaan Saya</h1>
            <p class="text-sm text-slate-500">Pantau status verifikasi, pengambilan alat, hingga pengembalian.</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="px-4 py-2.5 rounded-xl bg-forest-800 hover:bg-forest-900 text-white text-sm font-bold shadow-sm transition">
            + Sewa Alat Baru
        </a>
    </div>

    @if($penyewaanList->isEmpty())
        <div class="bg-white border border-stone-200 rounded-3xl p-12 text-center space-y-3 shadow-sm">
            <p class="text-lg font-extrabold text-slate-800">Belum ada transaksi penyewaan</p>
            <p class="text-sm text-slate-500">Mulai jelajahi katalog alat outdoor kami untuk menyewa.</p>
            <a href="{{ route('katalog.index') }}" class="inline-block px-5 py-2.5 rounded-xl bg-forest-800 text-white text-sm font-bold">
                Lihat Katalog
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($penyewaanList as $sewa)
                <div class="bg-white border border-stone-200 rounded-2xl p-5 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="font-extrabold text-slate-900">Sewa #{{ $sewa->id_sewa }}</span>
                            <x-status-badge :status="$sewa->status_sewa" />
                            @if($sewa->pembayaran)
                                <span class="text-xs text-slate-500">Bayar: <strong>{{ $sewa->pembayaran->status_bayar }}</strong></span>
                            @endif
                        </div>
                        <p class="text-sm text-slate-600">
                            {{ $sewa->tgl_sewa->format('d M Y') }} &rarr; {{ $sewa->tgl_kembali->format('d M Y') }} ({{ $sewa->durasiHari() }} hari)
                            • {{ $sewa->detailPenyewaan->count() }} jenis alat
                        </p>
                        <p class="text-xs text-slate-500">
                            Alat: {{ $sewa->detailPenyewaan->map(fn($d) => ($d->alat->nama_alat ?? '-') . " ({$d->jumlah}x)")->implode(', ') }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 md:text-right">
                        <div>
                            <span class="text-xs text-slate-400 block">Total Sewa</span>
                            <span class="text-lg font-extrabold text-forest-900">Rp {{ number_format($sewa->total_harga, 0, ',', '.') }}</span>
                            @if($sewa->pengembalian && $sewa->pengembalian->denda > 0)
                                <span class="block text-xs font-bold text-rose-600">+ Denda Rp {{ number_format($sewa->pengembalian->denda, 0, ',', '.') }}</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            @if($sewa->status_sewa === 'Menunggu Pembayaran')
                                <a href="{{ route('pembayaran.form', $sewa->id_sewa) }}" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-forest-950 text-xs font-extrabold transition">
                                    Bayar & Upload Bukti
                                </a>
                            @elseif($sewa->status_sewa === 'Ditolak')
                                <a href="{{ route('pembayaran.form', $sewa->id_sewa) }}" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold transition">
                                    Upload Ulang
                                </a>
                            @endif
                            <a href="{{ route('penyewaan.show', $sewa->id_sewa) }}" class="px-4 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-slate-800 text-xs font-bold transition">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
