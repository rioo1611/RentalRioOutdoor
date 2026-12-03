@extends('layouts.app')

@section('title', 'Kelola Data Alat Outdoor')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-stone-900">Kelola Data Alat Outdoor</h1>
            <p class="text-sm text-stone-500">Kelola stok, tarif sewa harian, dan status ketersediaan alat.</p>
        </div>
        <a href="{{ route('admin.alat.create') }}" class="px-4 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium transition">
            + Tambah Alat Outdoor
        </a>
    </div>

    <form method="GET" action="{{ route('admin.alat.index') }}" class="bg-white border border-stone-200 rounded-xl p-4 flex flex-wrap gap-3 items-center">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama alat..."
            class="flex-1 min-w-[200px] px-3.5 py-2 rounded-lg border border-stone-300 text-sm outline-none focus:border-stone-700">
        <select name="kategori" class="px-3.5 py-2 rounded-lg border border-stone-300 text-sm bg-white outline-none">
            <option value="">Semua Kategori</option>
            @foreach($kategoriList as $kat)
                <option value="{{ $kat->id_kategori }}" @selected((string)$idKategori === (string)$kat->id_kategori)>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-stone-900 text-white text-sm font-medium">Filter</button>
        @if($search || $idKategori)
            <a href="{{ route('admin.alat.index') }}" class="px-3 py-2 rounded-lg border border-stone-200 bg-stone-50 text-stone-700 text-sm font-medium">Reset</a>
        @endif
    </form>

    <div class="bg-white border border-stone-200 rounded-xl overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                <tr>
                    <th class="px-5 py-3">ID</th>
                    <th class="px-5 py-3">Nama Alat</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3 text-right">Harga / Hari</th>
                    <th class="px-5 py-3 text-center">Stok</th>
                    <th class="px-5 py-3 text-center">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($alatList as $alat)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-5 py-3.5 font-mono text-xs text-stone-500">#{{ $alat->id_alat }}</td>
                        <td class="px-5 py-3.5 font-semibold text-stone-900">{{ $alat->nama_alat }}</td>
                        <td class="px-5 py-3.5 text-stone-600">{{ $alat->kategori->nama_kategori ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-right font-semibold text-stone-900">Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-center font-bold {{ $alat->stok > 0 ? 'text-stone-800' : 'text-red-600' }}">{{ $alat->stok }}</td>
                        <td class="px-5 py-3.5 text-center"><x-status-badge :status="$alat->status" /></td>
                        <td class="px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                            <a href="{{ route('admin.alat.edit', $alat->id_alat) }}" class="inline-block px-3 py-1.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-900 hover:text-white text-stone-800 text-xs font-medium transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.alat.destroy', $alat->id_alat) }}" method="POST" class="inline"
                                onsubmit="return confirm('Yakin ingin menghapus {{ $alat->nama_alat }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-stone-500">Belum ada data alat outdoor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
