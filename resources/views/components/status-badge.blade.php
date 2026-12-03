@props(['status'])

@php
    $colorMap = [
        'Menunggu Pembayaran' => 'bg-slate-100 text-slate-700 border-slate-300',
        'Menunggu Verifikasi' => 'bg-amber-100 text-amber-800 border-amber-300',
        'Disetujui' => 'bg-sky-100 text-sky-800 border-sky-300',
        'Sedang Disewa' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
        'Selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
        'Ditolak' => 'bg-rose-100 text-rose-800 border-rose-300',
        'Dibatalkan' => 'bg-zinc-100 text-zinc-600 border-zinc-300',
        'Terverifikasi' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
        'Tersedia' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
        'Habis' => 'bg-rose-100 text-rose-800 border-rose-300',
        'Nonaktif' => 'bg-zinc-200 text-zinc-700 border-zinc-300',
    ];
    $classes = $colorMap[$status ?? ''] ?? 'bg-slate-100 text-slate-700 border-slate-200';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {$classes}"]) }}>
    {{ $status }}
</span>
