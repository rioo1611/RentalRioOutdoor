@props(['kategori' => '', 'class' => 'w-12 h-12 rounded-xl'])

@php
    $kat = strtolower((string) $kategori);
    if (str_contains($kat, 'tenda')) {
        $bg = 'bg-emerald-50 text-emerald-700 border-emerald-200';
        $type = 'tenda';
    } elseif (str_contains($kat, 'carrier') || str_contains($kat, 'tas')) {
        $bg = 'bg-amber-50 text-amber-700 border-amber-200';
        $type = 'carrier';
    } elseif (str_contains($kat, 'sleeping') || str_contains($kat, 'tidur')) {
        $bg = 'bg-sky-50 text-sky-700 border-sky-200';
        $type = 'sleeping';
    } elseif (str_contains($kat, 'masak') || str_contains($kat, 'logistik')) {
        $bg = 'bg-orange-50 text-orange-700 border-orange-200';
        $type = 'masak';
    } else {
        $bg = 'bg-indigo-50 text-indigo-700 border-indigo-200';
        $type = 'lampu';
    }
@endphp

<div {{ $attributes->merge(['class' => "{$class} {$bg} border flex items-center justify-center shrink-0"]) }}>
    @if ($type === 'tenda')
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 20h18L12 4 3 20z"/>
            <path d="M12 4v16"/>
            <path d="M9.5 20L12 14l2.5 6"/>
        </svg>
    @elseif ($type === 'carrier')
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 5a3 3 0 0 1 6 0"/>
            <rect x="6" y="6" width="12" height="15" rx="3"/>
            <path d="M6 12h12"/>
            <path d="M10 15h4"/>
        </svg>
    @elseif ($type === 'sleeping')
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="5" width="16" height="14" rx="4"/>
            <path d="M8 9h8"/>
            <path d="M8 13h8"/>
        </svg>
    @elseif ($type === 'masak')
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3c2 2.5 3 4.5 3 6.5a3 3 0 1 1-6 0c0-2 1-4 3-6.5z"/>
            <path d="M5 17h14"/>
            <path d="M7 17l-1 4"/>
            <path d="M17 17l1 4"/>
        </svg>
    @else
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 18h6"/>
            <path d="M10 21h4"/>
            <path d="M12 3a6 6 0 0 0-4 10.5c.6.6 1 1.4 1 2.5h6c0-1.1.4-1.9 1-2.5A6 6 0 0 0 12 3z"/>
        </svg>
    @endif
</div>
