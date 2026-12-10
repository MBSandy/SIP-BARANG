@props([
    'status',
    'variant' => null,
])

@php
    $map = [
        'Aktif' => 'green',
        'Nonaktif' => 'red',
        'Diterima' => 'green',
        'Selesai' => 'green',
        'Tersedia' => 'green',
        'Aman' => 'green',
        'Disetujui' => 'blue',
        'Diproses' => 'blue',
        'Menunggu' => 'orange',
        'Menipis' => 'orange',
        'Ditolak' => 'red',
        'Habis' => 'red',
    ];
    $colorClass = $variant ?? ($map[$status] ?? 'blue');
@endphp

<span {{ $attributes->merge(['class' => 'pill ' . $colorClass]) }}>{{ $status }}</span>
