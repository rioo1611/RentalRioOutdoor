@extends('layouts.app')

@section('title', 'Kelola Data Alat Outdoor')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Kelola Data Alat Outdoor</h1>
            <p class="text-sm text-slate-500">Kelola stok, tarif sewa harian, dan status ketersediaan alat.</p>
        </div>
        <a href="{{ route('admin.alat.create') }}" class="px-4 py-2 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition">
            + Tambah Alat Outdoor
        </a>
    </div>

    <form method="GET" action="{{ route('admin.alat.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 flex flex-wrap gap-3 items-center shadow-xs">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama alat..."
            class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-slate-300 text-sm outline-none focus:border-blue-600">
        <select name="kategori" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white outline-none">
            <option value="">Semua Kategori</option>
            @foreach($kategoriList as $kat)
                <option value="{{ $kat->id_kategori }}" @selected((string)$idKategori === (string)$kat->id_kategori)>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold">Filter</button>
        @if($search || $idKategori)
            <a href="{{ route('admin.alat.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 text-sm font-semibold">Reset</a>
        @endif
    </form>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-x-auto shadow-xs">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Alat</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3 text-right">Harga / Hari</th>
                    <th class="px-5 py-3 text-center">Stok</th>
                    <th class="px-5 py-3 text-center">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($alatList as $alat)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <img src="{{ $alat->gambarUrl() }}" alt="{{ $alat->nama_alat }}" class="w-12 h-9 rounded-lg object-cover border border-slate-200 shrink-0">
                                <div>
                                    <span class="font-bold text-slate-900 block">{{ $alat->nama_alat }}</span>
                                    <span class="text-[11px] font-mono text-slate-400">ID #{{ $alat->id_alat }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $alat->kategori->nama_kategori ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-right font-bold text-slate-900">Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-center font-extrabold {{ $alat->stok > 0 ? 'text-slate-800' : 'text-red-600' }}">{{ $alat->stok }}</td>
                        <td class="px-5 py-3.5 text-center"><x-status-badge :status="$alat->status" /></td>
                        <td class="px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                            <a href="{{ route('admin.alat.edit', $alat->id_alat) }}" class="inline-block px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-blue-600 hover:text-white hover:border-blue-600 text-slate-800 text-xs font-bold transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.alat.destroy', $alat->id_alat) }}" method="POST" class="inline"
                                onsubmit="return confirm('Yakin ingin menghapus {{ $alat->nama_alat }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada data alat outdoor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
