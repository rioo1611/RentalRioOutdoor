@extends('layouts.app')

@section('title', 'Data Pengembalian & Denda')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Riwayat Pengembalian &amp; Denda</h1>
            <p class="text-sm text-slate-500">Catatan pengembalian alat dan denda keterlambatan/kerusakan.</p>
        </div>
        <div class="flex gap-3 text-xs">
            <div class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-800 font-bold">
                Sewa Selesai: Rp {{ number_format($totalSewa, 0, ',', '.') }}
            </div>
            <div class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-red-700 font-bold">
                Total Denda: Rp {{ number_format($totalDenda, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-x-auto shadow-xs">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">ID Kembali</th>
                    <th class="px-5 py-3">ID Sewa</th>
                    <th class="px-5 py-3">Pelanggan</th>
                    <th class="px-5 py-3">Jadwal Kembali</th>
                    <th class="px-5 py-3">Tgl Dikembalikan</th>
                    <th class="px-5 py-3">Kondisi Alat</th>
                    <th class="px-5 py-3 text-right">Denda</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pengembalianList as $kembali)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-mono text-xs text-slate-500">#{{ $kembali->id_kembali }}</td>
                        <td class="px-5 py-3.5 font-bold text-slate-900">#{{ $kembali->id_sewa }}</td>
                        <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $kembali->penyewaan->user->nama ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $kembali->penyewaan?->tgl_kembali?->format('d M Y') ?? '-' }}</td>
                        <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $kembali->tgl_dikembalikan->format('d M Y') }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $kembali->denda > 0 ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-teal-50 text-teal-800 border-teal-200' }}">
                                {{ $kembali->kondisi_alat }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right font-extrabold {{ $kembali->denda > 0 ? 'text-red-600' : 'text-slate-700' }}">
                            Rp {{ number_format($kembali->denda, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.penyewaan.show', $kembali->id_sewa) }}" class="text-xs font-bold text-blue-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-slate-500">Belum ada catatan pengembalian alat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
