@extends('layouts.app')

@section('title', 'Keranjang Sewa')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-stone-900">Keranjang Penyewaan</h1>
            <p class="text-sm text-stone-500">Periksa tanggal sewa dan jumlah unit sebelum Checkout &amp; Upload KTP.</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="px-3.5 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-stone-700 text-sm font-medium transition">
            &larr; Katalog Alat
        </a>
    </div>

    @if(empty($items))
        <div class="bg-white border border-stone-200 rounded-xl p-12 text-center space-y-3">
            <p class="text-base font-semibold text-stone-800">Keranjang Anda masih kosong</p>
            <p class="text-sm text-stone-500">Silakan pilih alat outdoor yang tersedia di katalog kami.</p>
            <a href="{{ route('katalog.index') }}" class="inline-block px-5 py-2.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium transition">
                Lihat Katalog Alat
            </a>
        </div>
    @else
        <div class="grid lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-8 space-y-4">
                <form id="cartUpdateForm" action="{{ route('keranjang.update') }}" method="POST" class="bg-white border border-stone-200 rounded-xl p-6 space-y-5">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-4 pb-5 border-b border-stone-200">
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Tanggal Sewa</label>
                            <input type="date" name="tgl_sewa" value="{{ $tglSewa }}" min="{{ date('Y-m-d') }}" required
                                class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm font-medium focus:border-stone-700 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Tanggal Kembali (Durasi: {{ $durasi }} hari)</label>
                            <input type="date" name="tgl_kembali" value="{{ $tglKembali }}" min="{{ $tglSewa }}" required
                                class="w-full px-3.5 py-2 rounded-lg border border-stone-300 text-sm font-medium focus:border-stone-700 outline-none">
                        </div>
                    </div>

                    <div class="divide-y divide-stone-100">
                        @foreach($items as $item)
                            @php $alat = $item['alat']; @endphp
                            <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-start gap-3.5">
                                    <x-gear-icon :kategori="$alat->kategori->nama_kategori ?? ''" class="w-10 h-10 rounded-lg" />
                                    <div>
                                        <span class="text-xs text-stone-500">{{ $alat->kategori->nama_kategori ?? '-' }}</span>
                                        <h3 class="font-semibold text-stone-900 text-sm">{{ $alat->nama_alat }}</h3>
                                        <p class="text-xs text-stone-500 mt-0.5">
                                            Rp {{ number_format($alat->harga_per_hari, 0, ',', '.') }}/hari • Stok: {{ $alat->stok }}
                                        </p>
                                        @if(!$item['cukup'])
                                            <p class="text-xs font-semibold text-red-600 mt-1">Stok tidak mencukupi!</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 self-end sm:self-center">
                                    <div class="flex items-center gap-1.5">
                                        <label class="text-xs text-stone-500">Qty:</label>
                                        <input type="number" name="jumlah[{{ $alat->id_alat }}]" value="{{ $item['jumlah'] }}" min="1" max="{{ max(1, $alat->stok) }}"
                                            class="w-16 px-2 py-1.5 rounded-lg border border-stone-300 text-sm font-semibold text-center">
                                    </div>
                                    <div class="text-right min-w-[110px]">
                                        <span class="text-[11px] text-stone-400 block">Subtotal ({{ $durasi }} hr)</span>
                                        <span class="font-bold text-stone-900 text-sm">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                    </div>
                                    <button type="submit" form="hapus-{{ $alat->id_alat }}" class="px-2.5 py-1.5 rounded-lg text-xs font-medium text-red-600 hover:bg-red-50 transition">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-4 border-t border-stone-200 flex justify-end">
                        <button type="submit" class="px-4 py-2 rounded-lg border border-stone-300 bg-stone-50 hover:bg-stone-100 text-stone-800 text-sm font-medium transition">
                            Perbarui Keranjang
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

            <div class="lg:col-span-4 bg-white border border-stone-200 rounded-xl p-6 space-y-4">
                <h2 class="text-base font-bold text-stone-900">Ringkasan Sewa</h2>
                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between text-stone-600">
                        <span>Tanggal Sewa</span>
                        <span class="font-semibold text-stone-900">{{ \Carbon\Carbon::parse($tglSewa)->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <span>Tanggal Kembali</span>
                        <span class="font-semibold text-stone-900">{{ \Carbon\Carbon::parse($tglKembali)->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <span>Durasi</span>
                        <span class="font-semibold text-stone-900">{{ $durasi }} Hari</span>
                    </div>
                    <div class="pt-3 border-t border-stone-200 flex justify-between items-center">
                        <span class="font-semibold text-stone-800">Total Harga</span>
                        <span class="text-xl font-bold text-stone-900">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if($hasStockIssue)
                    <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                        Sesuaikan jumlah atau hapus alat yang stoknya tidak mencukupi sebelum Checkout.
                    </div>
                @else
                    <a href="{{ route('checkout.form') }}" class="block w-full text-center py-2.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-white font-semibold text-sm transition">
                        Checkout &amp; Upload Jaminan KTP &rarr;
                    </a>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
