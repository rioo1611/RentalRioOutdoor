@extends('layouts.app')

@section('title', 'Data Pengembalian & Denda')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Riwayat Pengembalian & Denda</h1>
            <p class="text-sm text-slate-500">Data langsung dari tabel <code class="text-forest-800 font-semibold">pengembalian</code> di MySQL.</p>
        </div>
        <div class="flex gap-3 text-sm">
            <div class="px-4 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 font-bold">
                Sewa Selesai: Rp {{ number_format($totalSewa, 0, ',', '.') }}
            </div>
            <div class="px-4 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 font-bold">
                Total Denda: Rp {{ number_format($totalDenda, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="bg-white border border-stone-200 rounded-2xl shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-slate-500">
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
                        <td class="px-5 py-3.5 font-mono text-xs text-slate-500">#{{ $kembali->id_kembali }}</td>
                        <td class="px-5 py-3.5 font-bold text-slate-900">#{{ $kembali->id_sewa }}</td>
                        <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $kembali->penyewaan->user->nama ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $kembali->penyewaan?->tgl_kembali?->format('d M Y') ?? '-' }}</td>
                        <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $kembali->tgl_dikembalikan->format('d M Y') }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $kembali->denda > 0 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                {{ $kembali->kondisi_alat }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right font-extrabold {{ $kembali->denda > 0 ? 'text-rose-600' : 'text-slate-700' }}">
                            Rp {{ number_format($kembali->denda, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.penyewaan.show', $kembali->id_sewa) }}" class="text-xs font-bold text-forest-700 hover:underline">Detail</a>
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
