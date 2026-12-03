@extends('layouts.app')

@section('title', 'Kelola Data Alat Outdoor')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Kelola Data Alat Outdoor</h1>
            <p class="text-sm text-slate-500">Data tersinkron langsung dengan tabel <code class="text-forest-800 font-semibold">alat_outdoor</code> di MySQL.</p>
        </div>
        <a href="{{ route('admin.alat.create') }}" class="px-5 py-2.5 rounded-xl bg-forest-800 hover:bg-forest-900 text-white text-sm font-bold shadow-sm transition">
            + Tambah Alat Outdoor
        </a>
    </div>

    <form method="GET" action="{{ route('admin.alat.index') }}" class="bg-white border border-stone-200 rounded-2xl p-4 shadow-sm flex flex-wrap gap-3 items-center">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama alat..."
            class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-stone-300 text-sm outline-none focus:border-forest-700">
        <select name="kategori" class="px-3.5 py-2 rounded-xl border border-stone-300 text-sm bg-white outline-none">
            <option value="">Semua Kategori</option>
            @foreach($kategoriList as $kat)
                <option value="{{ $kat->id_kategori }}" @selected((string)$idKategori === (string)$kat->id_kategori)>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-bold">Filter</button>
        @if($search || $idKategori)
            <a href="{{ route('admin.alat.index') }}" class="px-3 py-2 rounded-xl bg-stone-100 text-slate-700 text-sm font-bold">Reset</a>
        @endif
    </form>

    <div class="bg-white border border-stone-200 rounded-2xl shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-slate-500">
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
                        <td class="px-5 py-3.5 font-mono text-xs text-slate-500">#{{ $alat->id_alat }}</td>
                        <td class="px-5 py-3.5 font-bold text-slate-900">{{ $alat->nama_alat }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $alat->kategori->nama_kategori ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-right font-bold text-forest-900">Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-center font-extrabold {{ $alat->stok > 0 ? 'text-slate-800' : 'text-rose-600' }}">{{ $alat->stok }}</td>
                        <td class="px-5 py-3.5 text-center"><x-status-badge :status="$alat->status" /></td>
                        <td class="px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                            <a href="{{ route('admin.alat.edit', $alat->id_alat) }}" class="inline-block px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-forest-800 hover:text-white text-slate-800 text-xs font-bold transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.alat.destroy', $alat->id_alat) }}" method="POST" class="inline"
                                onsubmit="return confirm('Yakin ingin menghapus {{ $alat->nama_alat }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-slate-500">Belum ada data alat outdoor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
