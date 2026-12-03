@props(['status'])

@php
    $colorMap = [
        'Menunggu Pembayaran' => 'bg-stone-100 text-stone-700 border-stone-200',
        'Menunggu Verifikasi' => 'bg-amber-50 text-amber-800 border-amber-200',
        'Disetujui' => 'bg-sky-50 text-sky-800 border-sky-200',
        'Sedang Disewa' => 'bg-slate-100 text-slate-800 border-slate-300',
        'Selesai' => 'bg-[#EEF4F0] text-[#2F4F3E] border-[#D1E0D7]',
        'Ditolak' => 'bg-red-50 text-red-700 border-red-200',
        'Dibatalkan' => 'bg-stone-100 text-stone-500 border-stone-200',
        'Terverifikasi' => 'bg-[#EEF4F0] text-[#2F4F3E] border-[#D1E0D7]',
        'Tersedia' => 'bg-[#EEF4F0] text-[#2F4F3E] border-[#D1E0D7]',
        'Habis' => 'bg-red-50 text-red-700 border-red-200',
        'Nonaktif' => 'bg-stone-100 text-stone-500 border-stone-200',
    ];
    $classes = $colorMap[$status ?? ''] ?? 'bg-stone-100 text-stone-700 border-stone-200';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium border {$classes}"]) }}>
    {{ $status }}
</span>
