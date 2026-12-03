@extends('layouts.app')

@section('title', 'Data Pengembalian & Denda')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-stone-900">Riwayat Pengembalian &amp; Denda</h1>
            <p class="text-sm text-stone-500">Catatan pengembalian alat dan denda keterlambatan/kerusakan.</p>
        </div>
        <div class="flex gap-3 text-xs">
            <div class="px-3.5 py-2 rounded-lg bg-white border border-stone-200 text-stone-800 font-semibold">
                Sewa Selesai: Rp {{ number_format($totalSewa, 0, ',', '.') }}
            </div>
            <div class="px-3.5 py-2 rounded-lg bg-white border border-stone-200 text-red-700 font-semibold">
                Total Denda: Rp {{ number_format($totalDenda, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="bg-white border border-stone-200 rounded-xl overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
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
            <tbody class="divide-y divide-stone-100">
                @forelse($pengembalianList as $kembali)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-5 py-3.5 font-mono text-xs text-stone-500">#{{ $kembali->id_kembali }}</td>
                        <td class="px-5 py-3.5 font-semibold text-stone-900">#{{ $kembali->id_sewa }}</td>
                        <td class="px-5 py-3.5 font-medium text-stone-800">{{ $kembali->penyewaan->user->nama ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-stone-600">{{ $kembali->penyewaan?->tgl_kembali?->format('d M Y') ?? '-' }}</td>
                        <td class="px-5 py-3.5 font-medium text-stone-900">{{ $kembali->tgl_dikembalikan->format('d M Y') }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-medium border {{ $kembali->denda > 0 ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-[#EEF4F0] text-[#2F4F3E] border-[#D1E0D7]' }}">
                                {{ $kembali->kondisi_alat }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right font-bold {{ $kembali->denda > 0 ? 'text-red-600' : 'text-stone-700' }}">
                            Rp {{ number_format($kembali->denda, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.penyewaan.show', $kembali->id_sewa) }}" class="text-xs font-semibold text-stone-700 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-stone-500">Belum ada catatan pengembalian alat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
