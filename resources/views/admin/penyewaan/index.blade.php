@extends('layouts.app')

@section('title', 'Kelola & Verifikasi Penyewaan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Verifikasi & Transaksi Penyewaan</h1>
        <p class="text-sm text-slate-500">Verifikasi pembayaran & jaminan KTP, catat pengambilan alat, dan proses pengembalian.</p>
    </div>

    <div class="flex flex-wrap gap-2">
        @foreach(['semua' => 'Semua', 'Menunggu Verifikasi' => 'Menunggu Verifikasi', 'Disetujui' => 'Disetujui', 'Sedang Disewa' => 'Sedang Disewa', 'Selesai' => 'Selesai', 'Ditolak' => 'Ditolak', 'Menunggu Pembayaran' => 'Menunggu Bayar', 'Dibatalkan' => 'Dibatalkan'] as $key => $label)
            @php
                $cnt = $key === 'semua' ? $counts->sum() : ($counts[$key] ?? 0);
            @endphp
            <a href="{{ route('admin.penyewaan.index', ['status' => $key]) }}"
                class="px-3.5 py-2 rounded-xl text-xs font-bold border transition {{ $status === $key ? 'bg-forest-800 text-white border-forest-800' : 'bg-white text-slate-700 border-stone-200 hover:bg-stone-100' }}">
                {{ $label }} ({{ $cnt }})
            </a>
        @endforeach
    </div>

    <div class="bg-white border border-stone-200 rounded-2xl shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-slate-500">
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
                        <td class="px-5 py-3.5 font-mono text-xs font-bold text-slate-700">#{{ $sewa->id_sewa }}</td>
                        <td class="px-5 py-3.5">
                            <p class="font-bold text-slate-900">{{ $sewa->user->nama ?? '-' }}</p>
                            <p class="text-xs text-slate-500">{{ $sewa->user->no_hp ?? '' }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-xs">
                            <p class="font-semibold text-slate-800">{{ $sewa->tgl_sewa->format('d M Y') }} &rarr; {{ $sewa->tgl_kembali->format('d M Y') }}</p>
                            <p class="text-slate-500">{{ $sewa->durasiHari() }} hari • {{ $sewa->detailPenyewaan->sum('jumlah') }} unit</p>
                        </td>
                        <td class="px-5 py-3.5 text-right font-extrabold text-forest-900">
                            Rp {{ number_format($sewa->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 text-xs">
                            @if($sewa->pembayaran)
                                <p class="font-semibold text-slate-700">{{ $sewa->pembayaran->metode_bayar }}</p>
                                <x-status-badge :status="$sewa->pembayaran->status_bayar" />
                            @else
                                <span class="text-slate-400">Belum bayar</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <x-status-badge :status="$sewa->status_sewa" />
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.penyewaan.show', $sewa->id_sewa) }}" class="inline-block px-3.5 py-2 rounded-xl bg-forest-800 hover:bg-forest-900 text-white text-xs font-bold transition">
                                Kelola
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-slate-500">Belum ada data penyewaan untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
