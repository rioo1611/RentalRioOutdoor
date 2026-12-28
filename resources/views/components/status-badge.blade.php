@props(['status'])

@php
    $colorMap = [
        'Menunggu Pembayaran' => 'bg-slate-100 text-slate-700 border-slate-200',
        'Menunggu Verifikasi' => 'bg-amber-50 text-amber-800 border-amber-200',
        'Disetujui' => 'bg-blue-50 text-blue-700 border-blue-200',
        'Sedang Disewa' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'Selesai' => 'bg-teal-50 text-teal-800 border-teal-200',
        'Ditolak' => 'bg-red-50 text-red-700 border-red-200',
        'Dibatalkan' => 'bg-slate-100 text-slate-500 border-slate-200',
        'Terverifikasi' => 'bg-teal-50 text-teal-800 border-teal-200',
        'Tersedia' => 'bg-blue-50 text-blue-700 border-blue-200',
        'Habis' => 'bg-red-50 text-red-700 border-red-200',
        'Nonaktif' => 'bg-slate-100 text-slate-500 border-slate-200',
    ];
    $classes = $colorMap[$status ?? ''] ?? 'bg-slate-100 text-slate-700 border-slate-200';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {$classes}"]) }}>
    {{ $status }}
</span>
