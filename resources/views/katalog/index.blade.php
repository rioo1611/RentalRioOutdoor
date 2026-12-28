@extends('layouts.app')

@section('title', 'Katalog Alat Outdoor')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Katalog Alat Outdoor</h1>
            <p class="text-sm text-slate-500">Pilih alat serta tanggal sewa, lalu tambahkan ke keranjang jika stok tersedia.</p>
        </div>
        @auth
            @if(auth()->user()->isPelanggan())
                <a href="{{ route('keranjang.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-sm transition">
                    Buka Keranjang ({{ array_sum(session('cart', [])) }})
                </a>
            @endif
        @endauth
    </div>

    <form method="GET" action="{{ route('katalog.index') }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-xs grid sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
        <div class="lg:col-span-2">
            <label class="block text-xs font-bold text-slate-600 mb-1">Cari Nama Alat</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Contoh: Tenda, Carrier..."
                class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:border-blue-600 outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Kategori</label>
            <select name="kategori" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white focus:border-blue-600 outline-none">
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
                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:border-blue-600 outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal Kembali ({{ $durasi }} hari)</label>
            <input type="date" id="filter_tgl_kembali" name="tgl_kembali" value="{{ $tglKembali }}" min="{{ $tglSewa }}"
                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:border-blue-600 outline-none">
        </div>

        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition">
                Filter
            </button>
            <a href="{{ route('katalog.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-sm font-semibold">
                Reset
            </a>
        </div>
    </form>

    @if($alatList->isEmpty())
        <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center space-y-1.5">
            <p class="text-base font-bold text-slate-800">Alat tidak ditemukan</p>
            <p class="text-sm text-slate-500">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($alatList as $alat)
                @php
                    $tersedia = $alat->isAvailable();
                    $estimasiSubtotal = $alat->harga_per_hari * $durasi;
                @endphp
                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm flex flex-col justify-between group {{ $tersedia ? '' : 'opacity-85' }}">
                    <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                        <img src="{{ $alat->gambarUrl() }}" alt="{{ $alat->nama_alat }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/95 text-slate-800 shadow-xs">
                            {{ $alat->kategori->nama_kategori ?? '-' }}
                        </span>
                        <div class="absolute top-3 right-3">
                            <x-status-badge :status="$alat->status" />
                        </div>
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                        <div>
                            <h2 class="font-bold text-slate-900 text-base leading-snug">{{ $alat->nama_alat }}</h2>
                            <p class="text-xs mt-1 {{ $alat->stok > 0 ? 'text-slate-500' : 'text-red-600 font-semibold' }}">
                                Stok tersedia: <strong>{{ $alat->stok }} unit</strong>
                            </p>
                        </div>

                        <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 flex items-center justify-between text-sm">
                            <div>
                                <span class="text-[11px] text-slate-400 block">Harga / hari</span>
                                <span class="font-extrabold text-slate-900">Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[11px] text-slate-400 block">Estimasi {{ $durasi }} hari</span>
                                <span class="font-bold text-blue-700">Rp {{ number_format($estimasiSubtotal, 0, ',', '.') }}</span>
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
                                            class="w-16 px-2.5 py-2 rounded-xl border border-slate-300 text-sm font-bold text-center focus:border-blue-600 outline-none">
                                        <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition">
                                            + Keranjang
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.alat.edit', $alat->id_alat) }}" class="w-full text-center px-4 py-2 rounded-xl border border-slate-300 bg-slate-50 text-slate-800 text-xs font-bold">
                                        Edit Data Alat
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="w-full text-center px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition">
                                    Login untuk Menyewa
                                </a>
                            @endauth
                        @else
                            <button type="button" disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-400 text-sm font-bold cursor-not-allowed">
                                Stok Tidak Tersedia
                            </button>
                        @endif
                    </div>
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
