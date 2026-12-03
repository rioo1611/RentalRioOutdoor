@extends('layouts.app')

@section('title', 'Riwayat Penyewaan Saya')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-stone-900">Penyewaan Saya</h1>
            <p class="text-sm text-stone-500">Pantau status verifikasi, pengambilan alat, hingga pengembalian.</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="px-4 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-sm font-medium transition">
            + Sewa Alat Baru
        </a>
    </div>

    @if($penyewaanList->isEmpty())
        <div class="bg-white border border-stone-200 rounded-xl p-12 text-center space-y-3">
            <p class="text-base font-semibold text-stone-800">Belum ada transaksi penyewaan</p>
            <p class="text-sm text-stone-500">Mulai jelajahi katalog alat outdoor kami untuk menyewa.</p>
            <a href="{{ route('katalog.index') }}" class="inline-block px-5 py-2.5 rounded-lg bg-stone-900 text-white text-sm font-medium">
                Lihat Katalog
            </a>
        </div>
    @else
        <div class="space-y-3.5">
            @foreach($penyewaanList as $sewa)
                <div class="bg-white border border-stone-200 rounded-xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="font-bold text-stone-900">Sewa #{{ $sewa->id_sewa }}</span>
                            <x-status-badge :status="$sewa->status_sewa" />
                            @if($sewa->pembayaran)
                                <span class="text-xs text-stone-500">Bayar: <strong class="text-stone-700">{{ $sewa->pembayaran->status_bayar }}</strong></span>
                            @endif
                        </div>
                        <p class="text-sm text-stone-600">
                            {{ $sewa->tgl_sewa->format('d M Y') }} &rarr; {{ $sewa->tgl_kembali->format('d M Y') }} ({{ $sewa->durasiHari() }} hari)
                            • {{ $sewa->detailPenyewaan->count() }} jenis alat
                        </p>
                        <p class="text-xs text-stone-500">
                            Alat: {{ $sewa->detailPenyewaan->map(fn($d) => ($d->alat->nama_alat ?? '-') . " ({$d->jumlah}x)")->implode(', ') }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 md:text-right">
                        <div>
                            <span class="text-xs text-stone-400 block">Total Sewa</span>
                            <span class="text-base font-bold text-stone-900">Rp {{ number_format($sewa->total_harga, 0, ',', '.') }}</span>
                            @if($sewa->pengembalian && $sewa->pengembalian->denda > 0)
                                <span class="block text-xs font-semibold text-red-600">+ Denda Rp {{ number_format($sewa->pengembalian->denda, 0, ',', '.') }}</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            @if($sewa->status_sewa === 'Menunggu Pembayaran')
                                <a href="{{ route('pembayaran.form', $sewa->id_sewa) }}" class="px-3.5 py-2 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold transition">
                                    Bayar &amp; Upload Bukti
                                </a>
                            @elseif($sewa->status_sewa === 'Ditolak')
                                <a href="{{ route('pembayaran.form', $sewa->id_sewa) }}" class="px-3.5 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                                    Upload Ulang
                                </a>
                            @endif
                            <a href="{{ route('penyewaan.show', $sewa->id_sewa) }}" class="px-3.5 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-stone-800 text-xs font-semibold transition">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
