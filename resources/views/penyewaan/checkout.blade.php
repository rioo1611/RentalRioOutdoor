@extends('layouts.app')

@section('title', 'Checkout & Upload Jaminan KTP')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Langkah 1 dari 2</span>
        <h1 class="text-2xl font-extrabold text-slate-900 mt-0.5">Checkout &amp; Upload Jaminan KTP</h1>
        <p class="text-sm text-slate-500">Pastikan tanggal sewa dan foto KTP jelas untuk keperluan verifikasi Admin.</p>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-12 gap-6 items-start">
        @csrf

        <div class="lg:col-span-7 bg-white border border-slate-200 rounded-2xl p-6 space-y-5 shadow-xs">
            <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">Data Penyewa &amp; Jaminan KTP</h2>

            <div class="grid sm:grid-cols-2 gap-4 text-sm">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-xs text-slate-500 block">Nama Penyewa</span>
                    <span class="font-bold text-slate-900">{{ auth()->user()->nama }}</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-xs text-slate-500 block">Nomor HP</span>
                    <span class="font-bold text-slate-900">{{ auth()->user()->no_hp }}</span>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="tgl_sewa" class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Sewa</label>
                    <input type="date" id="tgl_sewa" name="tgl_sewa" value="{{ old('tgl_sewa', $tglSewa) }}" min="{{ date('Y-m-d') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold focus:border-blue-600 outline-none">
                </div>
                <div>
                    <label for="tgl_kembali" class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Kembali</label>
                    <input type="date" id="tgl_kembali" name="tgl_kembali" value="{{ old('tgl_kembali', $tglKembali) }}" min="{{ old('tgl_sewa', $tglSewa) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold focus:border-blue-600 outline-none">
                </div>
            </div>

            <div>
                <label for="foto_ktp" class="block text-xs font-bold text-slate-700 mb-1.5">Upload Foto Jaminan KTP <span class="text-red-600">*</span></label>
                <input type="file" id="foto_ktp" name="foto_ktp" accept="image/jpeg,image/png,image/webp" required
                    onchange="previewImage(event, 'ktpPreview')"
                    class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-slate-300 rounded-xl p-1.5">
                <p class="text-xs text-slate-500 mt-1.5">Format JPG, PNG, atau WEBP (maksimal 2 MB).</p>

                <div id="ktpPreviewWrap" class="hidden mt-3 p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-xs font-semibold text-slate-500 block mb-2">Preview Foto KTP:</span>
                    <img id="ktpPreview" alt="Preview KTP" class="max-h-52 rounded-lg border border-slate-200 object-contain">
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white border border-slate-200 rounded-2xl p-6 space-y-4 shadow-xs">
            <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">Rincian Alat Disewa</h2>

            <div class="space-y-3 text-sm">
                @foreach($items as $item)
                    @php $warnaItem = $item['warna'] ?? null; @endphp
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-2.5">
                            <img src="{{ $item['alat']->gambarUrl($warnaItem) }}" alt="{{ $item['alat']->nama_alat }}"
                                class="w-12 h-10 rounded-lg {{ $item['alat']->isStudioPhoto() ? 'object-contain bg-white p-0.5' : 'object-cover' }} border border-slate-200 shrink-0">
                            <div>
                                <p class="font-bold text-slate-800">{{ $item['alat']->nama_alat }}</p>
                                @if($warnaItem)
                                    <span class="inline-block text-[11px] font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded mt-0.5">Warna: {{ $warnaItem }}</span>
                                @endif
                                <p class="text-xs text-slate-500">{{ $item['jumlah'] }} unit × Rp {{ number_format($item['alat']->harga_per_hari, 0, ',', '.') }}/hari</p>
                            </div>
                        </div>
                        <span class="font-extrabold text-slate-900 item-daily shrink-0" data-daily="{{ $item['alat']->harga_per_hari * $item['jumlah'] }}">
                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-slate-200 space-y-2 text-sm">
                <div class="flex justify-between text-slate-600">
                    <span>Durasi Sewa</span>
                    <span id="durasiLabel" class="font-bold text-blue-700">{{ $durasi }} Hari</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-slate-900">Total Pembayaran</span>
                    <span id="totalLabel" class="text-xl font-extrabold text-slate-900">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                </div>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm transition shadow-sm">
                Buat Pesanan &amp; Lanjut Bayar &rarr;
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function previewImage(event, targetId) {
    const file = event.target.files[0];
    const img = document.getElementById(targetId);
    const wrap = document.getElementById(targetId + 'Wrap');
    if (file && img && wrap) {
        img.src = URL.createObjectURL(file);
        wrap.classList.remove('hidden');
    }
}

const sInput = document.getElementById('tgl_sewa');
const kInput = document.getElementById('tgl_kembali');
const recalcTotal = () => {
    if (!sInput.value || !kInput.value) return;
    if (kInput.value < sInput.value) kInput.value = sInput.value;
    kInput.min = sInput.value;
    const d1 = new Date(sInput.value);
    const d2 = new Date(kInput.value);
    const diff = Math.max(1, Math.round((d2 - d1) / (1000 * 60 * 60 * 24)));
    document.getElementById('durasiLabel').textContent = diff + ' Hari';
    let total = 0;
    document.querySelectorAll('.item-daily').forEach(el => {
        const daily = parseInt(el.dataset.daily, 10);
        const sub = daily * diff;
        el.textContent = 'Rp ' + sub.toLocaleString('id-ID');
        total += sub;
    });
    document.getElementById('totalLabel').textContent = 'Rp ' + total.toLocaleString('id-ID');
};
sInput?.addEventListener('change', recalcTotal);
kInput?.addEventListener('change', recalcTotal);
</script>
@endpush
@endsection
