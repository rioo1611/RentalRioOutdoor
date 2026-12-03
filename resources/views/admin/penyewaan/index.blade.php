@extends('layouts.app')

@section('title', 'Kelola & Verifikasi Penyewaan')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-stone-900">Verifikasi &amp; Transaksi Penyewaan</h1>
        <p class="text-sm text-stone-500">Verifikasi pembayaran &amp; jaminan KTP, catat pengambilan alat, dan proses pengembalian.</p>
    </div>

    <div class="flex flex-wrap gap-2">
        @foreach(['semua' => 'Semua', 'Menunggu Verifikasi' => 'Menunggu Verifikasi', 'Disetujui' => 'Disetujui', 'Sedang Disewa' => 'Sedang Disewa', 'Selesai' => 'Selesai', 'Ditolak' => 'Ditolak', 'Menunggu Pembayaran' => 'Menunggu Bayar', 'Dibatalkan' => 'Dibatalkan'] as $key => $label)
            @php
                $cnt = $key === 'semua' ? $counts->sum() : ($counts[$key] ?? 0);
            @endphp
            <a href="{{ route('admin.penyewaan.index', ['status' => $key]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-medium border transition {{ $status === $key ? 'bg-stone-900 text-white border-stone-900' : 'bg-white text-stone-700 border-stone-200 hover:bg-stone-50' }}">
                {{ $label }} ({{ $cnt }})
            </a>
        @endforeach
    </div>

    <div class="bg-white border border-stone-200 rounded-xl overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                <tr>
                    <th class="px-5 py-3">ID Sewa</th>
                    <th class="px-5 py-3">Pelanggan</th>
                    <th class="px-5 py-3">Periode Sewa</th>
                    <th class="px-5 py-3 text-right">Total</th>
                    <th class="px-5 py-3">Pembayaran</th>
                    <th class="px-5 py-3 text-center">Status Sewa</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($penyewaanList as $sewa)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold text-stone-700">#{{ $sewa->id_sewa }}</td>
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-stone-900">{{ $sewa->user->nama ?? '-' }}</p>
                            <p class="text-xs text-stone-500">{{ $sewa->user->no_hp ?? '' }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-xs">
                            <p class="font-medium text-stone-800">{{ $sewa->tgl_sewa->format('d M Y') }} &rarr; {{ $sewa->tgl_kembali->format('d M Y') }}</p>
                            <p class="text-stone-500">{{ $sewa->durasiHari() }} hari • {{ $sewa->detailPenyewaan->sum('jumlah') }} unit</p>
                        </td>
                        <td class="px-5 py-3.5 text-right font-bold text-stone-900">
                            Rp {{ number_format($sewa->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 text-xs">
                            @if($sewa->pembayaran)
                                <p class="font-medium text-stone-700">{{ $sewa->pembayaran->metode_bayar }}</p>
                                <x-status-badge :status="$sewa->pembayaran->status_bayar" />
                            @else
                                <span class="text-stone-400">Belum bayar</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <x-status-badge :status="$sewa->status_sewa" />
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.penyewaan.show', $sewa->id_sewa) }}" class="inline-block px-3.5 py-1.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-xs font-medium transition">
                                Kelola
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-stone-500">Belum ada data penyewaan untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
