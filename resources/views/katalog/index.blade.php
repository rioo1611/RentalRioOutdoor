@extends('layouts.app')

@section('title', 'Katalog Alat Outdoor')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Katalog Alat Outdoor</h1>
            <p class="text-sm text-slate-500">Pilih alat & tanggal sewa, lalu tambahkan ke keranjang jika stok tersedia.</p>
        </div>
        @auth
            @if(auth()->user()->isPelanggan())
                <a href="{{ route('keranjang.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-forest-950 font-extrabold text-sm shadow-sm transition">
                    Buka Keranjang ({{ array_sum(session('cart', [])) }})
                </a>
            @endif
        @endauth
    </div>

    <form method="GET" action="{{ route('katalog.index') }}" class="bg-white border border-stone-200 rounded-2xl p-5 shadow-sm grid sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
        <div class="lg:col-span-2">
            <label class="block text-xs font-bold text-slate-600 mb-1">Cari Nama Alat</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Contoh: Tenda, Carrier..."
                class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm focus:border-forest-700 outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Kategori</label>
            <select name="kategori" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm bg-white focus:border-forest-700 outline-none">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $kat)
                    <option value="{{ $kat->id_kategori }}" @selected((string)$idKategori === (string)$kat->id_kategori)>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal Sewa</label>
            <input type="date" id="filter_tgl_sewa" name="tgl_sewa" value="{{ $tglSewa }}" min="{{ date('Y-m-d') }}"
                class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm focus:border-forest-700 outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal Kembali ({{ $durasi }} hari)</label>
            <input type="date" id="filter_tgl_kembali" name="tgl_kembali" value="{{ $tglKembali }}" min="{{ $tglSewa }}"
                class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm focus:border-forest-700 outline-none">
        </div>

        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-forest-800 hover:bg-forest-900 text-white text-sm font-bold transition">
                Terapkan
            </button>
            <a href="{{ route('katalog.index') }}" class="px-3 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-slate-700 text-sm font-bold">
                Reset
            </a>
        </div>
    </form>

    @if($alatList->isEmpty())
        <div class="bg-white border border-stone-200 rounded-2xl p-12 text-center space-y-2">
            <p class="text-lg font-bold text-slate-800">Alat tidak ditemukan</p>
            <p class="text-sm text-slate-500">Coba ubah kata kunci pencarian atau filter kategori.</p>
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($alatList as $alat)
                @php
                    $tersedia = $alat->isAvailable();
                    $estimasiSubtotal = $alat->harga_per_hari * $durasi;
                @endphp
                <div class="bg-white border {{ $tersedia ? 'border-stone-200' : 'border-rose-200 bg-rose-50/20' }} rounded-2xl p-5 shadow-sm flex flex-col justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <x-gear-icon :kategori="$alat->kategori->nama_kategori ?? ''" />
                        <div class="flex-1 min-w-0">
                            <span class="text-xs font-bold text-forest-700">{{ $alat->kategori->nama_kategori ?? '-' }}</span>
                            <h2 class="font-extrabold text-slate-900 text-base leading-snug mt-0.5">{{ $alat->nama_alat }}</h2>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <x-status-badge :status="$alat->status" />
                                <span class="text-xs font-semibold {{ $alat->stok > 0 ? 'text-slate-600' : 'text-rose-600 font-bold' }}">
                                    Stok: {{ $alat->stok }} unit
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-stone-50 rounded-xl p-3 flex items-center justify-between text-sm">
                        <div>
                            <span class="text-xs text-slate-500 block">Harga / hari</span>
                            <span class="font-extrabold text-forest-900">Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-slate-500 block">Estimasi {{ $durasi }} hari</span>
                            <span class="font-bold text-slate-800">Rp {{ number_format($estimasiSubtotal, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    @if($tersedia)
                        @auth
                            @if(auth()->user()->isPelanggan())
                                <form action="{{ route('keranjang.tambah') }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    <input type="hidden" name="id_alat" value="{{ $alat->id_alat }}">
                                    <input type="hidden" name="tgl_sewa" value="{{ $tglSewa }}" class="sync-tgl-sewa">
                                    <input type="hidden" name="tgl_kembali" value="{{ $tglKembali }}" class="sync-tgl-kembali">
                                    <input type="number" name="jumlah" value="1" min="1" max="{{ $alat->stok }}"
                                        class="w-20 px-3 py-2 rounded-xl border border-stone-300 text-sm font-bold text-center focus:border-forest-700 outline-none">
                                    <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-forest-800 hover:bg-forest-900 text-white text-sm font-bold transition">
                                        + Keranjang
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('admin.alat.edit', $alat->id_alat) }}" class="w-full text-center px-4 py-2 rounded-xl bg-amber-100 text-amber-900 text-xs font-bold">
                                    Edit Data Alat (Mode Admin)
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="w-full text-center px-4 py-2.5 rounded-xl bg-forest-800 hover:bg-forest-900 text-white text-sm font-bold transition">
                                Login untuk Menyewa
                            </a>
                        @endauth
                    @else
                        <button type="button" disabled class="w-full px-4 py-2.5 rounded-xl bg-stone-200 text-stone-500 text-sm font-bold cursor-not-allowed">
                            Stok Tidak Tersedia
                        </button>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>

<script>
const tglSewaInput = document.getElementById('filter_tgl_sewa');
const tglKembaliInput = document.getElementById('filter_tgl_kembali');
if (tglSewaInput && tglKembaliInput) {
    const syncDates = () => {
        if (tglKembaliInput.value < tglSewaInput.value) {
            tglKembaliInput.value = tglSewaInput.value;
        }
        tglKembaliInput.min = tglSewaInput.value;
        document.querySelectorAll('.sync-tgl-sewa').forEach(el => el.value = tglSewaInput.value);
        document.querySelectorAll('.sync-tgl-kembali').forEach(el => el.value = tglKembaliInput.value);
    };
    tglSewaInput.addEventListener('change', syncDates);
    tglKembaliInput.addEventListener('change', syncDates);
}
</script>
@endsection
