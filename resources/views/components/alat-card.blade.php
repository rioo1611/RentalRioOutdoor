@props([
    'alat',
    'durasi' => 1,
    'tglSewa' => null,
    'tglKembali' => null,
    'showDurasiEstimasi' => false,
    'selectedWarna' => null,
])

@php
    $tersedia = $alat->isAvailable();
    $varianList = $alat->varianWarna();
    $hasVarian = ! empty($varianList);
    $activeWarna = $selectedWarna;
    if ($hasVarian && (! $activeWarna || ! in_array($activeWarna, array_column($varianList, 'nama'), true))) {
        $activeWarna = $varianList[0]['nama'];
    }
    $initialImg = $alat->gambarUrl($activeWarna);
    $isStudio = $alat->isStudioPhoto();
    $estimasiSubtotal = $alat->harga_per_hari * max(1, (int) $durasi);
@endphp

<div data-alat-card data-kategori-id="{{ $alat->id_kategori }}"
    class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm flex flex-col justify-between group {{ $tersedia ? '' : 'opacity-85' }}">
    <div class="relative aspect-[16/10] overflow-hidden {{ $isStudio ? 'bg-white border-b border-slate-100' : 'bg-slate-100' }}">
        <img data-alat-img src="{{ $initialImg }}" alt="{{ $alat->nama_alat }}"
            class="w-full h-full {{ $isStudio ? 'object-contain p-2' : 'object-cover group-hover:scale-105' }} transition duration-300">
        <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-900/80 text-white shadow-xs">
            {{ $alat->kategori->nama_kategori ?? '-' }}
        </span>
        <div class="absolute top-3 right-3">
            <x-status-badge :status="$alat->status" />
        </div>
    </div>

    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
        <div class="space-y-2.5">
            <div>
                <h3 class="font-bold text-slate-900 text-base leading-snug">{{ $alat->nama_alat }}</h3>
                <p class="text-xs mt-1 {{ $alat->stok > 0 ? 'text-slate-500' : 'text-red-600 font-semibold' }}">
                    Stok tersedia: <strong>{{ $alat->stok }} unit</strong>
                </p>
            </div>

            @if($hasVarian)
                <div class="pt-2 border-t border-slate-100 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500">Pilihan Warna: <strong data-warna-label class="text-slate-900">{{ $activeWarna }}</strong></span>
                        @if($alat->hasSpecSheet())
                            <button type="button" data-spec-btn data-spec-img="{{ $alat->kategori?->gambarUrl() ?? asset('images/kategori/carrier.jpg') }}"
                                class="text-[11px] font-semibold text-blue-600 hover:underline">
                                Lihat Semua &amp; Spek
                            </button>
                        @endif
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($varianList as $varian)
                            @php $isSelected = $varian['nama'] === $activeWarna; @endphp
                            <button type="button"
                                data-variant-btn
                                data-variant-name="{{ $varian['nama'] }}"
                                data-variant-img="{{ $varian['gambar'] }}"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-semibold border transition {{ $isSelected ? 'border-blue-600 bg-blue-50 text-blue-700 ring-1 ring-blue-600' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-400' }}">
                                <span class="w-3 h-3 rounded-full border border-black/15 shrink-0" style="background-color: {{ $varian['hex'] }};"></span>
                                <span>{{ $varian['nama'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-3">
            <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 flex items-center justify-between text-sm">
                <div>
                    <span class="text-[11px] text-slate-400 block">Harga / hari</span>
                    <span class="font-extrabold text-slate-900">Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}</span>
                </div>
                @if($showDurasiEstimasi)
                    <div class="text-right">
                        <span class="text-[11px] text-slate-400 block">Estimasi {{ $durasi }} hari</span>
                        <span class="font-bold text-blue-700">Rp {{ number_format($estimasiSubtotal, 0, ',', '.') }}</span>
                    </div>
                @else
                    <span class="text-[11px] font-semibold text-slate-500">Siap Disewa</span>
                @endif
            </div>

            @if($tersedia)
                @auth
                    @if(auth()->user()->isPelanggan())
                        <form action="{{ route('keranjang.tambah') }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <input type="hidden" name="id_alat" value="{{ $alat->id_alat }}">
                            @if($hasVarian)
                                <input type="hidden" name="warna" value="{{ $activeWarna }}" data-warna-input>
                            @endif
                            @if($tglSewa && $tglKembali)
                                <input type="hidden" name="tgl_sewa" value="{{ $tglSewa }}" class="sync-tgl-sewa">
                                <input type="hidden" name="tgl_kembali" value="{{ $tglKembali }}" class="sync-tgl-kembali">
                            @endif
                            <input type="number" name="jumlah" value="1" min="1" max="{{ $alat->stok }}"
                                class="w-16 px-2.5 py-2 rounded-xl border border-slate-300 text-sm font-bold text-center focus:border-blue-600 outline-none">
                            <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition">
                                + Keranjang
                            </button>
                        </form>
                    @else
                        <a href="{{ route('admin.alat.edit', $alat->id_alat) }}" class="block w-full text-center px-4 py-2 rounded-xl border border-slate-300 bg-slate-50 text-slate-800 text-xs font-bold">
                            Edit Data Alat
                        </a>
                    @endif
                @else
                    <a href="{{ route('katalog.index', ['kategori' => $alat->id_kategori]) }}"
                        class="block w-full text-center px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition">
                        Sewa Alat
                    </a>
                @endauth
            @else
                <button type="button" disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-400 text-sm font-bold cursor-not-allowed">
                    Stok Tidak Tersedia
                </button>
            @endif
        </div>
    </div>
</div>
