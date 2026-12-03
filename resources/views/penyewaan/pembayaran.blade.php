@extends('layouts.app')

@section('title', 'Bayar & Upload Bukti Transfer')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <span class="text-xs font-bold uppercase tracking-wider text-forest-700">
            {{ $penyewaan->status_sewa === 'Ditolak' ? 'Upload Ulang Bukti Pembayaran & KTP' : 'Langkah 2 dari 2' }}
        </span>
        <h1 class="text-2xl font-extrabold text-slate-900 mt-0.5">
            Bayar & Upload Bukti Transfer — Sewa #{{ $penyewaan->id_sewa }}
        </h1>
        <p class="text-sm text-slate-500">Transfer sesuai nominal tagihan, lalu unggah bukti transfer agar Admin dapat memverifikasi pesanan Anda.</p>
    </div>

    @if($penyewaan->status_sewa === 'Ditolak')
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
            <p class="font-extrabold">Pesanan sebelumnya ditolak oleh Admin.</p>
            <p class="text-xs mt-1">Silakan unggah ulang bukti transfer yang valid (dan perbarui foto KTP bila perlu).</p>
        </div>
    @endif

    <div class="grid md:grid-cols-12 gap-6 items-start">
        <div class="md:col-span-5 space-y-4">
            <div class="bg-forest-950 text-white rounded-2xl p-6 shadow-sm space-y-4">
                <div>
                    <span class="text-xs text-emerald-300 font-semibold">Total Tagihan Sewa</span>
                    <p class="text-3xl font-extrabold text-amber-400 mt-1">Rp {{ number_format($penyewaan->total_harga, 0, ',', '.') }}</p>
                    <p class="text-xs text-stone-300 mt-1">
                        {{ $penyewaan->tgl_sewa->format('d M Y') }} &rarr; {{ $penyewaan->tgl_kembali->format('d M Y') }} ({{ $penyewaan->durasiHari() }} hari)
                    </p>
                </div>

                <div class="pt-4 border-t border-white/15 space-y-2.5 text-xs">
                    <p class="font-bold text-emerald-200 uppercase tracking-wider">Rekening & Metode Tujuan:</p>
                    <div class="p-3 rounded-xl bg-white/10">
                        <p class="font-bold text-white">Bank BCA — 1234567890</p>
                        <p class="text-stone-300">a.n. RioRentalOutdoor</p>
                    </div>
                    <div class="p-3 rounded-xl bg-white/10">
                        <p class="font-bold text-white">Bank BRI — 098765432100</p>
                        <p class="text-stone-300">a.n. RioRentalOutdoor</p>
                    </div>
                    <div class="p-3 rounded-xl bg-white/10">
                        <p class="font-bold text-white">QRIS / E-Wallet — 081234567890</p>
                        <p class="text-stone-300">DANA / OVO / GoPay a.n. RioRentalOutdoor</p>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('pembayaran.store', $penyewaan->id_sewa) }}" method="POST" enctype="multipart/form-data"
            class="md:col-span-7 bg-white border border-stone-200 rounded-2xl p-6 shadow-sm space-y-5">
            @csrf

            <div>
                <label for="metode_bayar" class="block text-sm font-bold text-slate-700 mb-1.5">Metode Pembayaran <span class="text-rose-600">*</span></label>
                <select id="metode_bayar" name="metode_bayar" required
                    class="w-full px-4 py-2.5 rounded-xl border border-stone-300 bg-white text-sm font-semibold focus:border-forest-700 outline-none">
                    @php
                        $currentMethod = old('metode_bayar', $penyewaan->pembayaran->metode_bayar ?? 'Transfer Bank BCA');
                    @endphp
                    @foreach(['Transfer Bank BCA', 'Transfer Bank BRI', 'QRIS', 'E-Wallet'] as $method)
                        <option value="{{ $method }}" @selected($currentMethod === $method)>{{ $method }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="bukti_bayar" class="block text-sm font-bold text-slate-700 mb-1.5">Upload Bukti Transfer <span class="text-rose-600">*</span></label>
                <input type="file" id="bukti_bayar" name="bukti_bayar" accept="image/jpeg,image/png,image/webp" required
                    onchange="previewImg(event, 'buktiPreview')"
                    class="w-full text-sm text-slate-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-forest-50 file:text-forest-800 hover:file:bg-forest-100 border border-stone-300 rounded-xl p-1.5">
                <div id="buktiPreviewWrap" class="hidden mt-3 p-3 rounded-xl bg-stone-50 border border-stone-200">
                    <img id="buktiPreview" alt="Preview Bukti Bayar" class="max-h-48 rounded-lg object-contain">
                </div>
            </div>

            @if($penyewaan->status_sewa === 'Ditolak')
                <div>
                    <label for="foto_ktp" class="block text-sm font-bold text-slate-700 mb-1.5">Upload Ulang Foto KTP (Opsional)</label>
                    <input type="file" id="foto_ktp" name="foto_ktp" accept="image/jpeg,image/png,image/webp"
                        class="w-full text-sm text-slate-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-50 file:text-amber-800 border border-stone-300 rounded-xl p-1.5">
                    <p class="text-xs text-slate-500 mt-1">Kosongkan jika KTP sebelumnya sudah jelas.</p>
                </div>
            @endif

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="flex-1 py-3 rounded-xl bg-forest-800 hover:bg-forest-900 text-white font-extrabold text-sm shadow-sm transition">
                    Kirim Bukti Pembayaran
                </button>
                <a href="{{ route('penyewaan.show', $penyewaan->id_sewa) }}" class="px-4 py-3 rounded-xl bg-stone-100 hover:bg-stone-200 text-slate-700 font-bold text-sm">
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
