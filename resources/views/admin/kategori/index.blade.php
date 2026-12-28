@extends('layouts.app')

@section('title', 'Kelola Data Kategori')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">Kelola Data Kategori</h1>
        <p class="text-sm text-slate-500">Tambah, ubah, atau hapus kategori alat outdoor.</p>
    </div>

    <div class="grid md:grid-cols-12 gap-6 items-start">
        <form action="{{ route('admin.kategori.store') }}" method="POST" class="md:col-span-4 bg-white border border-slate-200 rounded-2xl p-5 space-y-4 shadow-xs">
            @csrf
            <h2 class="font-extrabold text-slate-900 text-sm">Tambah Kategori Baru</h2>
            <div>
                <label for="nama_kategori" class="block text-xs font-bold text-slate-600 mb-1">Nama Kategori</label>
                <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" required
                    placeholder="Contoh: Sepatu & Trekking"
                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:border-blue-600 outline-none">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition">
                + Simpan Kategori
            </button>
        </form>

        <div class="md:col-span-8 bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3 text-center">Alat</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($kategoriList as $kat)
                        <tr>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.kategori.update', $kat->id_kategori) }}" method="POST" class="flex items-center gap-2.5">
                                    @csrf
                                    @method('PUT')
                                    <img src="{{ $kat->gambarUrl() }}" alt="{{ $kat->nama_kategori }}" class="w-10 h-10 rounded-lg object-cover border border-slate-200 shrink-0">
                                    <input type="text" name="nama_kategori" value="{{ $kat->nama_kategori }}" required
                                        class="px-3 py-1.5 rounded-lg border border-slate-300 text-sm font-semibold w-full focus:border-blue-600 outline-none">
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-slate-50 hover:bg-blue-600 hover:text-white hover:border-blue-600 text-xs font-bold transition shrink-0">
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
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-8 text-center text-slate-500">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
