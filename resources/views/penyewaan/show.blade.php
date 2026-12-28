@extends('layouts.app')

@section('title', 'Detail Penyewaan #' . $penyewaan->id_sewa)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('penyewaan.index') }}" class="text-xs font-bold text-blue-600 hover:underline">&larr; Kembali ke Penyewaan Saya</a>
            <div class="flex items-center gap-3 mt-1">
                <h1 class="text-2xl font-extrabold text-slate-900">Detail Penyewaan #{{ $penyewaan->id_sewa }}</h1>
                <x-status-badge :status="$penyewaan->status_sewa" />
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            @if(in_array($penyewaan->status_sewa, ['Menunggu Pembayaran', 'Ditolak'], true))
                <a href="{{ route('pembayaran.form', $penyewaan->id_sewa) }}" class="px-4 py-2 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition">
                    {{ $penyewaan->status_sewa === 'Ditolak' ? 'Upload Ulang Bukti & KTP' : 'Bayar & Upload Bukti Transfer' }}
                </a>
                <form action="{{ route('penyewaan.batalkan', $penyewaan->id_sewa) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini? Stok alat akan dikembalikan.')">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-full bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 font-bold text-xs transition">
                        Batalkan Pesanan
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if($penyewaan->status_sewa === 'Ditolak')
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-sm">
            <p class="font-bold">Pesanan Ditolak / Upload Ulang</p>
            <p class="text-xs mt-1">Admin menolak bukti pembayaran atau jaminan KTP Anda. Silakan klik <strong>Upload Ulang Bukti &amp; KTP</strong> atau batalkan pesanan.</p>
        </div>
    @elseif($penyewaan->status_sewa === 'Disetujui')
        <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 text-sm">
            <p class="font-bold">Pembayaran &amp; KTP Disetujui</p>
            <p class="text-xs mt-1">Silakan datang ke toko <strong>RioRentalOutdoor</strong> pada tanggal <strong>{{ $penyewaan->tgl_sewa->format('d M Y') }}</strong> untuk mengambil alat.</p>
        </div>
    @elseif($penyewaan->status_sewa === 'Sedang Disewa')
        <div class="p-4 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-900 text-sm">
            <p class="font-bold">Status: Sedang Disewa</p>
            <p class="text-xs mt-1">Harap kembalikan seluruh alat dalam kondisi baik paling lambat <strong>{{ $penyewaan->tgl_kembali->format('d M Y') }}</strong>.</p>
        </div>
    @endif

    <div class="grid md:grid-cols-12 gap-6 items-start">
        <div class="md:col-span-7 space-y-5">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4 shadow-xs">
                <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">Daftar Alat Disewa</h2>
                <div class="divide-y divide-slate-100 text-sm">
                    @foreach($penyewaan->detailPenyewaan as $detail)
                        @php $warnaSewa = session("sewa_warna.{$penyewaan->id_sewa}.{$detail->id_alat}"); @endphp
                        <div class="py-3 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                @if($detail->alat)
                                    <img src="{{ $detail->alat->gambarUrl($warnaSewa) }}" alt="{{ $detail->alat->nama_alat }}"
                                        class="w-12 h-10 rounded-lg {{ $detail->alat->isStudioPhoto() ? 'object-contain bg-white p-0.5' : 'object-cover' }} border border-slate-200 shrink-0">
                                @endif
                                <div>
                                    <p class="font-bold text-slate-900">{{ $detail->alat->nama_alat ?? '-' }}</p>
                                    @if($warnaSewa)
                                        <span class="inline-block text-[11px] font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded my-0.5">Warna: {{ $warnaSewa }}</span>
                                    @endif
                                    <p class="text-xs text-slate-500">
                                        {{ $detail->alat->kategori->nama_kategori ?? '-' }} • {{ $detail->jumlah }} unit × {{ $penyewaan->durasiHari() }} hari
                                    </p>
                                </div>
                            </div>
                            <span class="font-extrabold text-slate-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="pt-3 border-t border-slate-200 flex justify-between items-center">
                    <span class="font-bold text-slate-700">Total Biaya Sewa ({{ $penyewaan->durasiHari() }} hari)</span>
                    <span class="text-xl font-extrabold text-slate-900">Rp {{ number_format($penyewaan->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>

            @if($penyewaan->pengembalian)
                <div class="bg-teal-50 border border-teal-200 rounded-2xl p-6 space-y-3">
                    <h2 class="text-base font-extrabold text-teal-900">Catatan Pengembalian Alat</h2>
                    <div class="grid sm:grid-cols-3 gap-3 text-sm">
                        <div>
                            <span class="text-xs text-teal-700 block">Tanggal Dikembalikan</span>
                            <span class="font-bold text-slate-900">{{ $penyewaan->pengembalian->tgl_dikembalikan->format('d M Y') }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-teal-700 block">Kondisi Alat</span>
                            <span class="font-bold text-slate-900">{{ $penyewaan->pengembalian->kondisi_alat }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-teal-700 block">Denda</span>
                            <span class="font-extrabold {{ $penyewaan->pengembalian->denda > 0 ? 'text-red-700' : 'text-slate-900' }}">
                                Rp {{ number_format($penyewaan->pengembalian->denda, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="md:col-span-5 space-y-5">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4 text-sm shadow-xs">
                <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">Dokumen &amp; Pembayaran</h2>

                <div class="space-y-2">
                    <p class="text-xs font-bold text-slate-500">Jaminan Foto KTP</p>
                    <a href="{{ asset('storage/' . $penyewaan->foto_ktp) }}" target="_blank" class="block">
                        <img src="{{ asset('storage/' . $penyewaan->foto_ktp) }}" alt="Foto KTP" class="w-full max-h-48 object-contain rounded-xl border border-slate-200 bg-slate-50 p-1">
                    </a>
                </div>

                @if($penyewaan->pembayaran)
                    <div class="pt-3 border-t border-slate-100 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-500">Pembayaran ({{ $penyewaan->pembayaran->metode_bayar }})</span>
                            <x-status-badge :status="$penyewaan->pembayaran->status_bayar" />
                        </div>
                        <a href="{{ asset('storage/' . $penyewaan->pembayaran->bukti_bayar) }}" target="_blank" class="block">
                            <img src="{{ asset('storage/' . $penyewaan->pembayaran->bukti_bayar) }}" alt="Bukti Transfer" class="w-full max-h-56 object-contain rounded-xl border border-slate-200 bg-slate-50 p-1">
                        </a>
                    </div>
                @else
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold">
                        Belum ada bukti pembayaran diunggah.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
