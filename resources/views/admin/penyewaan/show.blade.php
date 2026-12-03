@extends('layouts.app')

@section('title', 'Kelola Penyewaan #' . $penyewaan->id_sewa)

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.penyewaan.index') }}" class="text-xs font-bold text-forest-700 hover:underline">&larr; Kembali ke Daftar Penyewaan</a>
            <div class="flex items-center gap-3 mt-1">
                <h1 class="text-2xl font-extrabold text-slate-900">Kelola Penyewaan #{{ $penyewaan->id_sewa }}</h1>
                <x-status-badge :status="$penyewaan->status_sewa" />
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white border border-stone-200 rounded-2xl p-6 shadow-sm space-y-4">
                <h2 class="font-extrabold text-slate-900 text-base border-b border-stone-100 pb-3">Informasi Pelanggan & Jadwal Sewa</h2>
                <div class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-xs text-slate-500 block">Nama Pelanggan</span>
                        <span class="font-bold text-slate-900">{{ $penyewaan->user->nama ?? '-' }}</span>
                        <span class="block text-xs text-slate-500">{{ $penyewaan->user->email ?? '' }} • {{ $penyewaan->user->no_hp ?? '' }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 block">Periode Sewa</span>
                        <span class="font-bold text-slate-900">{{ $penyewaan->tgl_sewa->format('d M Y') }} &rarr; {{ $penyewaan->tgl_kembali->format('d M Y') }}</span>
                        <span class="block text-xs font-semibold text-forest-700">Durasi: {{ $penyewaan->durasiHari() }} Hari</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-stone-100">
                    <h3 class="text-xs font-bold uppercase text-slate-500 mb-2">Rincian Alat</h3>
                    <div class="divide-y divide-stone-100 text-sm">
                        @foreach($penyewaan->detailPenyewaan as $detail)
                            <div class="py-2.5 flex justify-between gap-4">
                                <div>
                                    <span class="font-bold text-slate-900">{{ $detail->alat->nama_alat ?? '-' }}</span>
                                    <span class="block text-xs text-slate-500">{{ $detail->jumlah }} unit (stok tersisa di gudang: {{ $detail->alat->stok ?? 0 }})</span>
                                </div>
                                <span class="font-bold text-slate-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="pt-3 border-t border-stone-200 flex justify-between items-center">
                        <span class="font-bold text-slate-700">Total Biaya Sewa</span>
                        <span class="text-xl font-extrabold text-forest-900">Rp {{ number_format($penyewaan->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="bg-white border border-stone-200 rounded-2xl p-5 shadow-sm space-y-2">
                    <p class="text-xs font-bold uppercase text-slate-500">Jaminan Foto KTP</p>
                    <a href="{{ asset('storage/' . $penyewaan->foto_ktp) }}" target="_blank">
                        <img src="{{ asset('storage/' . $penyewaan->foto_ktp) }}" alt="KTP" class="w-full h-52 object-contain rounded-xl bg-stone-50 border border-stone-200 p-1">
                    </a>
                </div>

                <div class="bg-white border border-stone-200 rounded-2xl p-5 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-bold uppercase text-slate-500">Bukti Bayar</p>
                        @if($penyewaan->pembayaran)
                            <x-status-badge :status="$penyewaan->pembayaran->status_bayar" />
                        @endif
                    </div>
                    @if($penyewaan->pembayaran)
                        <p class="text-xs font-semibold text-slate-700">Metode: {{ $penyewaan->pembayaran->metode_bayar }}</p>
                        <a href="{{ asset('storage/' . $penyewaan->pembayaran->bukti_bayar) }}" target="_blank">
                            <img src="{{ asset('storage/' . $penyewaan->pembayaran->bukti_bayar) }}" alt="Bukti Bayar" class="w-full h-44 object-contain rounded-xl bg-stone-50 border border-stone-200 p-1">
                        </a>
                    @else
                        <div class="h-44 flex items-center justify-center rounded-xl bg-stone-50 border border-dashed border-stone-300 text-xs text-slate-500">
                            Pelanggan belum mengunggah bukti bayar
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 space-y-5">
            @if($penyewaan->status_sewa === 'Menunggu Verifikasi')
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 shadow-sm space-y-4">
                    <h2 class="font-extrabold text-amber-950 text-base">Admin Verifikasi Bayar & KTP</h2>
                    <p class="text-xs text-amber-800 leading-relaxed">Periksa kecocokan nominal transfer dan kejelasan identitas KTP pelanggan di samping, lalu pilih keputusan verifikasi:</p>

                    <div class="grid grid-cols-2 gap-3">
                        <form action="{{ route('admin.penyewaan.verifikasi', $penyewaan->id_sewa) }}" method="POST">
                            @csrf
                            <input type="hidden" name="aksi" value="setujui">
                            <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-sm transition">
                                Setujui
                            </button>
                        </form>
                        <form action="{{ route('admin.penyewaan.verifikasi', $penyewaan->id_sewa) }}" method="POST">
                            @csrf
                            <input type="hidden" name="aksi" value="tolak">
                            <button type="submit" class="w-full py-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-sm shadow-sm transition">
                                Tolak
                            </button>
                        </form>
                    </div>
                </div>
            @elseif($penyewaan->status_sewa === 'Disetujui')
                <div class="bg-sky-50 border border-sky-200 rounded-2xl p-6 shadow-sm space-y-4">
                    <h2 class="font-extrabold text-sky-950 text-base">Pengambilan Alat oleh Pelanggan</h2>
                    <p class="text-xs text-sky-800">Jika pelanggan sudah hadir di toko untuk mengambil perlengkapan, klik tombol di bawah untuk mengubah status menjadi <strong>Sedang Disewa</strong>.</p>
                    <form action="{{ route('admin.penyewaan.ambil', $penyewaan->id_sewa) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-3 rounded-xl bg-sky-700 hover:bg-sky-800 text-white font-extrabold text-sm shadow-sm transition">
                            Pelanggan Mengambil Alat (Sedang Disewa)
                        </button>
                    </form>
                </div>
            @elseif($penyewaan->status_sewa === 'Sedang Disewa')
                <form action="{{ route('admin.penyewaan.pengembalian', $penyewaan->id_sewa) }}" method="POST" class="bg-white border-2 border-indigo-200 rounded-2xl p-6 shadow-sm space-y-4">
                    @csrf
                    <div>
                        <h2 class="font-extrabold text-slate-900 text-base">Cek Kondisi & Waktu Pengembalian</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Jadwal kembali seharusnya: <strong>{{ $penyewaan->tgl_kembali->format('d M Y') }}</strong></p>
                    </div>

                    <div>
                        <label for="tgl_dikembalikan" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Dikembalikan</label>
                        <input type="date" id="tgl_dikembalikan" name="tgl_dikembalikan" value="{{ old('tgl_dikembalikan', date('Y-m-d')) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm font-semibold">
                    </div>

                    <div>
                        <label for="kondisi_alat" class="block text-xs font-bold text-slate-700 mb-1">Kondisi Alat & Ketepatan Waktu</label>
                        <select id="kondisi_alat" name="kondisi_alat" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-white text-sm font-semibold">
                            @foreach(['Aman & Tepat Waktu', 'Telat', 'Rusak Ringan', 'Rusak Berat', 'Telat & Rusak'] as $kondisi)
                                <option value="{{ $kondisi }}" @selected(old('kondisi_alat', $hariTelat > 0 ? 'Telat' : 'Aman & Tepat Waktu') === $kondisi)>{{ $kondisi }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="denda" class="block text-xs font-bold text-slate-700 mb-1">Hitung & Bayar Denda (Rp)</label>
                        <input type="number" id="denda" name="denda" value="{{ old('denda', $estimasiDendaTelat) }}" min="0" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm font-extrabold text-rose-700">
                        <p id="lateHint" class="text-xs text-slate-500 mt-1">
                            @if($hariTelat > 0)
                                Terlambat {{ $hariTelat }} hari × tarif Rp {{ number_format($penyewaan->tarifHarianTotal(), 0, ',', '.') }}/hari = saran denda Rp {{ number_format($estimasiDendaTelat, 0, ',', '.') }}.
                            @else
                                Tepat waktu (denda Rp 0 jika alat aman).
                            @endif
                        </p>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-sm transition">
                        Selesai & Kembalikan Stok Alat
                    </button>
                </form>
            @elseif($penyewaan->status_sewa === 'Selesai' && $penyewaan->pengembalian)
                <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-6 shadow-sm space-y-3 text-sm">
                    <h2 class="font-extrabold text-emerald-950 text-base">Status: Selesai & Stok Kembali</h2>
                    <div class="space-y-1.5">
                        <p><span class="text-emerald-700">Tanggal Dikembalikan:</span> <strong>{{ $penyewaan->pengembalian->tgl_dikembalikan->format('d M Y') }}</strong></p>
                        <p><span class="text-emerald-700">Kondisi Alat:</span> <strong>{{ $penyewaan->pengembalian->kondisi_alat }}</strong></p>
                        <p><span class="text-emerald-700">Denda Dibayar:</span> <strong class="text-rose-700">Rp {{ number_format($penyewaan->pengembalian->denda, 0, ',', '.') }}</strong></p>
                    </div>
                </div>
            @endif

            @if(in_array($penyewaan->status_sewa, ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Ditolak'], true))
                <div class="bg-white border border-stone-200 rounded-2xl p-5 shadow-sm space-y-3">
                    <p class="text-xs text-slate-500">Jika pelanggan batal menyewa atau tidak melakukan upload ulang:</p>
                    <form action="{{ route('admin.penyewaan.batalkan', $penyewaan->id_sewa) }}" method="POST"
                        onsubmit="return confirm('Batalkan pesanan #{{ $penyewaan->id_sewa }} dan kembalikan stok alat?')">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-stone-100 hover:bg-rose-50 hover:text-rose-700 text-slate-700 font-bold text-xs transition">
                            Batalkan Pesanan & Pulihkan Stok
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
const tglKembaliTarget = new Date("{{ $penyewaan->tgl_kembali->format('Y-m-d') }}T00:00:00");
const dailyRate = {{ $penyewaan->tarifHarianTotal() }};
const tglDikembalikanEl = document.getElementById('tgl_dikembalikan');
const kondisiEl = document.getElementById('kondisi_alat');
const dendaEl = document.getElementById('denda');
const hintEl = document.getElementById('lateHint');

if (tglDikembalikanEl && kondisiEl && dendaEl && hintEl) {
    tglDikembalikanEl.addEventListener('change', () => {
        if (!tglDikembalikanEl.value) return;
        const retDate = new Date(tglDikembalikanEl.value + "T00:00:00");
        const diffDays = Math.max(0, Math.round((retDate - tglKembaliTarget) / (1000 * 60 * 60 * 24)));
        const suggestedFine = diffDays * dailyRate;
        dendaEl.value = suggestedFine;
        if (diffDays > 0) {
            if (kondisiEl.value === 'Aman & Tepat Waktu') kondisiEl.value = 'Telat';
            hintEl.textContent = `Terlambat ${diffDays} hari × Rp ${dailyRate.toLocaleString('id-ID')}/hari = saran denda Rp ${suggestedFine.toLocaleString('id-ID')}.`;
        } else {
            if (kondisiEl.value === 'Telat') kondisiEl.value = 'Aman & Tepat Waktu';
            hintEl.textContent = 'Tepat waktu (denda Rp 0 jika alat aman).';
        }
    });
}
</script>
@endpush
@endsection
