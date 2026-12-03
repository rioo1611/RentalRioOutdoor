@extends('layouts.app')

@section('title', 'Kelola Data Kategori')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-stone-900">Kelola Data Kategori</h1>
        <p class="text-sm text-stone-500">Tambah, ubah, atau hapus kategori alat outdoor.</p>
    </div>

    <div class="grid md:grid-cols-12 gap-6 items-start">
        <form action="{{ route('admin.kategori.store') }}" method="POST" class="md:col-span-4 bg-white border border-stone-200 rounded-xl p-5 space-y-4">
            @csrf
            <h2 class="font-bold text-stone-900 text-sm">Tambah Kategori Baru</h2>
            <div>
                <label for="nama_kategori" class="block text-xs font-semibold text-stone-600 mb-1">Nama Kategori</label>
                <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" required
                    placeholder="Contoh: Sepatu & Trekking"
                    class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm focus:border-stone-700 outline-none">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium transition">
                + Simpan Kategori
            </button>
        </form>

        <div class="md:col-span-8 bg-white border border-stone-200 rounded-xl overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-5 py-3">ID</th>
                        <th class="px-5 py-3">Nama Kategori</th>
                        <th class="px-5 py-3 text-center">Alat</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($kategoriList as $kat)
                        <tr>
                            <td class="px-5 py-3.5 font-mono text-xs text-stone-500">#{{ $kat->id_kategori }}</td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.kategori.update', $kat->id_kategori) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="nama_kategori" value="{{ $kat->nama_kategori }}" required
                                        class="px-3 py-1.5 rounded-lg border border-stone-300 text-sm font-medium w-full focus:border-stone-700 outline-none">
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-stone-300 bg-stone-50 hover:bg-stone-900 hover:text-white text-xs font-medium transition shrink-0">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-center font-semibold text-stone-700">{{ $kat->alat_outdoor_count }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <form action="{{ route('admin.kategori.destroy', $kat->id_kategori) }}" method="POST"
                                    onsubmit="return confirm('Hapus kategori {{ $kat->nama_kategori }}?')" class="inline">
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
                            <td colspan="4" class="px-5 py-8 text-center text-stone-500">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
