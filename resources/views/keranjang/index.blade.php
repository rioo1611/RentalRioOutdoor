@extends('layouts.app')

@section('title', 'Keranjang Sewa')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Keranjang Penyewaan</h1>
            <p class="text-sm text-slate-500">Atur tanggal sewa dan jumlah unit sebelum Checkout & Upload KTP.</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="px-4 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-slate-800 text-sm font-bold transition">
            &larr; Tambah Alat Lain
        </a>
    </div>

    @if(empty($items))
        <div class="bg-white border border-stone-200 rounded-3xl p-12 text-center space-y-4 shadow-sm">
            <p class="text-lg font-extrabold text-slate-800">Keranjang Anda masih kosong</p>
            <p class="text-sm text-slate-500">Silakan pilih alat outdoor yang tersedia di katalog kami.</p>
            <a href="{{ route('katalog.index') }}" class="inline-block px-6 py-3 rounded-xl bg-forest-800 hover:bg-forest-900 text-white text-sm font-bold transition">
                Lihat Katalog Alat Outdoor
            </a>
        </div>
    @else
        <div class="grid lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-8 space-y-4">
                <form id="cartUpdateForm" action="{{ route('keranjang.update') }}" method="POST" class="bg-white border border-stone-200 rounded-2xl p-6 shadow-sm space-y-5">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-4 pb-5 border-b border-stone-200">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal Sewa</label>
                            <input type="date" name="tgl_sewa" value="{{ $tglSewa }}" min="{{ date('Y-m-d') }}" required
                                class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm font-semibold focus:border-forest-700 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal Kembali (Durasi: {{ $durasi }} hari)</label>
                            <input type="date" name="tgl_kembali" value="{{ $tglKembali }}" min="{{ $tglSewa }}" required
                                class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm font-semibold focus:border-forest-700 outline-none">
                        </div>
                    </div>

                    <div class="divide-y divide-stone-100">
                        @foreach($items as $item)
                            @php $alat = $item['alat']; @endphp
                            <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-start gap-3.5">
                                    <x-gear-icon :kategori="$alat->kategori->nama_kategori ?? ''" class="w-11 h-11 rounded-xl" />
                                    <div>
                                        <span class="text-xs font-bold text-forest-700">{{ $alat->kategori->nama_kategori ?? '-' }}</span>
                                        <h3 class="font-extrabold text-slate-900 text-sm">{{ $alat->nama_alat }}</h3>
                                        <p class="text-xs text-slate-500 mt-0.5">
                                            Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}/hari • Stok tersedia: {{ $alat->stok }}
                                        </p>
                                        @if(!$item['cukup'])
                                            <p class="text-xs font-bold text-rose-600 mt-1">Stok tidak mencukupi!</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 self-end sm:self-center">
                                    <div class="flex items-center gap-1.5">
                                        <label class="text-xs font-semibold text-slate-500">Qty:</label>
                                        <input type="number" name="jumlah[{{ $alat->id_alat }}]" value="{{ $item['jumlah'] }}" min="1" max="{{ max(1, $alat->stok) }}"
                                            class="w-16 px-2.5 py-1.5 rounded-lg border border-stone-300 text-sm font-bold text-center">
                                    </div>
                                    <div class="text-right min-w-[110px]">
                                        <span class="text-[11px] text-slate-400 block">Subtotal ({{ $durasi }} hr)</span>
                                        <span class="font-extrabold text-slate-900 text-sm">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                    </div>
                                    <button type="submit" form="hapus-{{ $alat->id_alat }}" class="px-2.5 py-1.5 rounded-lg text-xs font-bold text-rose-600 hover:bg-rose-50 transition">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-4 border-t border-stone-200 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-stone-800 hover:bg-slate-900 text-white text-sm font-bold transition">
                            Simpan Perubahan Keranjang
                        </button>
                    </div>
                </form>

                @foreach($items as $item)
                    <form id="hapus-{{ $item['alat']->id_alat }}" action="{{ route('keranjang.hapus', $item['alat']->id_alat) }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @endforeach
            </div>

            <div class="lg:col-span-4 bg-white border border-stone-200 rounded-2xl p-6 shadow-sm space-y-4">
                <h2 class="text-lg font-extrabold text-slate-900">Ringkasan Sewa</h2>
                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Tanggal Sewa</span>
                        <span class="font-bold text-slate-900">{{ \Carbon\Carbon::parse($tglSewa)->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Tanggal Kembali</span>
                        <span class="font-bold text-slate-900">{{ \Carbon\Carbon::parse($tglKembali)->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Durasi Sewa</span>
                        <span class="font-bold text-forest-800">{{ $durasi }} Hari</span>
                    </div>
                    <div class="pt-3 border-t border-stone-200 flex justify-between items-center">
                        <span class="font-bold text-slate-800">Total Harga</span>
                        <span class="text-xl font-extrabold text-forest-900">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if($hasStockIssue)
                    <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                        Perbarui jumlah atau hapus alat yang stoknya habis sebelum Checkout.
                    </div>
                @else
                    <a href="{{ route('checkout.form') }}" class="block w-full text-center py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-forest-950 font-extrabold text-sm shadow-sm transition">
                        Checkout & Upload Jaminan KTP &rarr;
                    </a>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
