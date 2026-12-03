@extends('layouts.app')

@section('title', 'Bayar & Upload Bukti Transfer')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-stone-500">
            {{ $penyewaan->status_sewa === 'Ditolak' ? 'Upload Ulang Bukti Pembayaran & KTP' : 'Langkah 2 dari 2' }}
        </span>
        <h1 class="text-2xl font-bold text-stone-900 mt-0.5">
            Bayar &amp; Upload Bukti Transfer — Sewa #{{ $penyewaan->id_sewa }}
        </h1>
        <p class="text-sm text-stone-500">Transfer sesuai total tagihan, lalu unggah bukti transfer agar Admin dapat memverifikasi pesanan Anda.</p>
    </div>

    @if($penyewaan->status_sewa === 'Ditolak')
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-sm">
            <p class="font-bold">Pesanan sebelumnya ditolak oleh Admin.</p>
            <p class="text-xs mt-1">Silakan unggah ulang bukti transfer yang valid (dan perbarui foto KTP bila perlu).</p>
        </div>
    @endif

    <div class="grid md:grid-cols-12 gap-6 items-start">
        <div class="md:col-span-5 space-y-4">
            <div class="bg-stone-900 text-white rounded-xl p-6 space-y-4">
                <div>
                    <span class="text-xs text-stone-300 font-medium">Total Tagihan Sewa</span>
                    <p class="text-3xl font-bold text-white mt-1">Rp {{ number_format($penyewaan->total_harga, 0, ',', '.') }}</p>
                    <p class="text-xs text-stone-300 mt-1">
                        {{ $penyewaan->tgl_sewa->format('d M Y') }} &rarr; {{ $penyewaan->tgl_kembali->format('d M Y') }} ({{ $penyewaan->durasiHari() }} hari)
                    </p>
                </div>

                <div class="pt-4 border-t border-stone-700 space-y-2.5 text-xs">
                    <p class="font-semibold text-stone-300 uppercase tracking-wider">Rekening Tujuan:</p>
                    <div class="p-3 rounded-lg bg-stone-800 border border-stone-700">
                        <p class="font-semibold text-white">Bank BCA — 1234567890</p>
                        <p class="text-stone-400">a.n. RioRentalOutdoor</p>
                    </div>
                    <div class="p-3 rounded-lg bg-stone-800 border border-stone-700">
                        <p class="font-semibold text-white">Bank BRI — 098765432100</p>
                        <p class="text-stone-400">a.n. RioRentalOutdoor</p>
                    </div>
                    <div class="p-3 rounded-lg bg-stone-800 border border-stone-700">
                        <p class="font-semibold text-white">QRIS / E-Wallet — 081234567890</p>
                        <p class="text-stone-400">DANA / OVO / GoPay a.n. RioRentalOutdoor</p>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('pembayaran.store', $penyewaan->id_sewa) }}" method="POST" enctype="multipart/form-data"
            class="md:col-span-7 bg-white border border-stone-200 rounded-xl p-6 space-y-5">
            @csrf

            <div>
                <label for="metode_bayar" class="block text-xs font-semibold text-stone-700 mb-1.5">Metode Pembayaran <span class="text-red-600">*</span></label>
                <select id="metode_bayar" name="metode_bayar" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 bg-white text-sm font-medium focus:border-stone-700 outline-none">
                    @php
                        $currentMethod = old('metode_bayar', $penyewaan->pembayaran->metode_bayar ?? 'Transfer Bank BCA');
                    @endphp
                    @foreach(['Transfer Bank BCA', 'Transfer Bank BRI', 'QRIS', 'E-Wallet'] as $method)
                        <option value="{{ $method }}" @selected($currentMethod === $method)>{{ $method }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="bukti_bayar" class="block text-xs font-semibold text-stone-700 mb-1.5">Upload Bukti Transfer <span class="text-red-600">*</span></label>
                <input type="file" id="bukti_bayar" name="bukti_bayar" accept="image/jpeg,image/png,image/webp" required
                    onchange="previewImg(event, 'buktiPreview')"
                    class="w-full text-sm text-stone-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-800 hover:file:bg-stone-200 border border-stone-300 rounded-lg p-1.5">
                <div id="buktiPreviewWrap" class="hidden mt-3 p-3 rounded-lg bg-stone-50 border border-stone-200">
                    <img id="buktiPreview" alt="Preview Bukti Bayar" class="max-h-48 rounded-lg object-contain">
                </div>
            </div>

            @if($penyewaan->status_sewa === 'Ditolak')
                <div>
                    <label for="foto_ktp" class="block text-xs font-semibold text-stone-700 mb-1.5">Upload Ulang Foto KTP (Opsional)</label>
                    <input type="file" id="foto_ktp" name="foto_ktp" accept="image/jpeg,image/png,image/webp"
                        class="w-full text-sm text-stone-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-800 border border-stone-300 rounded-lg p-1.5">
                    <p class="text-xs text-stone-500 mt-1">Kosongkan jika KTP sebelumnya sudah jelas.</p>
                </div>
            @endif

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="flex-1 py-2.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-white font-semibold text-sm transition">
                    Kirim Bukti Pembayaran
                </button>
                <a href="{{ route('penyewaan.show', $penyewaan->id_sewa) }}" class="px-4 py-2.5 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-stone-700 font-medium text-sm">
                    Detail
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewImg(event, targetId) {
    const file = event.target.files[0];
    const img = document.getElementById(targetId);
    const wrap = document.getElementById(targetId + 'Wrap');
    if (file && img && wrap) {
        img.src = URL.createObjectURL(file);
        wrap.classList.remove('hidden');
    }
}
</script>
@endpush
@endsection
