@extends('layouts.app')

@section('title', 'Katalog Alat Outdoor')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Katalog Alat Outdoor</h1>
            <p class="text-sm text-slate-500">Pilih alat, warna varian (jika tersedia), serta tanggal sewa, lalu tambahkan ke keranjang.</p>
        </div>
        @auth
            @if(auth()->user()->isPelanggan())
                <a href="{{ route('keranjang.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-sm transition">
                    Buka Keranjang ({{ array_sum(session('cart', [])) }})
                </a>
            @endif
        @endauth
    </div>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('katalog.index', array_filter(['search' => $search, 'tgl_sewa' => $tglSewa, 'tgl_kembali' => $tglKembali])) }}"
            class="px-4 py-2 rounded-full text-xs font-bold border transition {{ empty($idKategori) ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:border-blue-500' }}">
            Semua Kategori
        </a>
        @foreach($kategoriList as $kat)
            <a href="{{ route('katalog.index', array_filter(['kategori' => $kat->id_kategori, 'search' => $search, 'tgl_sewa' => $tglSewa, 'tgl_kembali' => $tglKembali])) }}"
                class="px-4 py-2 rounded-full text-xs font-bold border transition {{ (string)$idKategori === (string)$kat->id_kategori ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:border-blue-500' }}">
                {{ $kat->nama_kategori }}
            </a>
        @endforeach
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
                <x-alat-card
                    :alat="$alat"
                    :durasi="$durasi"
                    :tgl-sewa="$tglSewa"
                    :tgl-kembali="$tglKembali"
                    :show-durasi-estimasi="true"
                />
            @endforeach
        </div>
    @endif
</div>

@push('scripts')
@include('partials.variant-switcher-script')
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
@endpush
@endsection
