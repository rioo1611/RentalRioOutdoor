@extends('layouts.app')

@section('title', 'Kelola Data Kategori')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Kelola Data Kategori</h1>
        <p class="text-sm text-slate-500">Tambah, ubah, atau hapus kategori alat outdoor (tabel <code class="text-forest-800 font-semibold">kategori</code>).</p>
    </div>

    <div class="grid md:grid-cols-12 gap-6 items-start">
        <form action="{{ route('admin.kategori.store') }}" method="POST" class="md:col-span-4 bg-white border border-stone-200 rounded-2xl p-5 shadow-sm space-y-4">
            @csrf
            <h2 class="font-extrabold text-slate-900 text-base">Tambah Kategori Baru</h2>
            <div>
                <label for="nama_kategori" class="block text-xs font-bold text-slate-600 mb-1">Nama Kategori</label>
                <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" required
                    placeholder="Contoh: Sepatu & Trekking"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-forest-700 outline-none">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-forest-800 hover:bg-forest-900 text-white text-sm font-bold transition">
                + Simpan Kategori
            </button>
        </form>

        <div class="md:col-span-8 bg-white border border-stone-200 rounded-2xl shadow-sm overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">ID</th>
                        <th class="px-5 py-3">Nama Kategori</th>
                        <th class="px-5 py-3 text-center">Jumlah Alat</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($kategoriList as $kat)
                        <tr>
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-500">#{{ $kat->id_kategori }}</td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.kategori.update', $kat->id_kategori) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="nama_kategori" value="{{ $kat->nama_kategori }}" required
                                        class="px-3 py-1.5 rounded-lg border border-stone-300 text-sm font-semibold w-full focus:border-forest-700 outline-none">
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-forest-800 hover:text-white text-xs font-bold transition shrink-0">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-center font-bold text-slate-700">{{ $kat->alat_outdoor_count }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <form action="{{ route('admin.kategori.destroy', $kat->id_kategori) }}" method="POST"
                                    onsubmit="return confirm('Hapus kategori {{ $kat->nama_kategori }}?')" class="inline">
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
                            <td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
