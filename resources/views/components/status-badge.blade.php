@props([
    'status' => 'pending',
    'label' => null,
])

@php
    $styles = [
        'pending' => 'border-warning/30 bg-warning-container text-on-warning-container',
        'approved' => 'border-success/30 bg-success-container text-on-success-container',
        'registered' => 'border-success/30 bg-success-container text-on-success-container',
        'checked_in' => 'border-primary/30 bg-primary-container text-on-primary-container',
        'rejected' => 'border-error/30 bg-error-container text-on-error-container',
        'cancelled' => 'border-outline-variant bg-surface-subtle text-on-surface-subtle',
        'active' => 'border-success/30 bg-success-container text-on-success-container',
        'inactive' => 'border-outline-variant bg-surface-subtle text-on-surface-subtle',
        'expired' => 'border-error/30 bg-error-container text-on-error-container',
        'invalid' => 'border-error/30 bg-error-container text-on-error-container',
        'duplicate' => 'border-warning/30 bg-warning-container text-on-warning-container',
        'success' => 'border-success/30 bg-success-container text-on-success-container',
    ];

    $text = $label ?? [
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'registered' => 'Terdaftar',
        'checked_in' => 'Sudah Check-in',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
        'active' => 'Aktif',
        'inactive' => 'Nonaktif',
        'expired' => 'Kedaluwarsa',
        'invalid' => 'Tidak Valid',
        'duplicate' => 'Duplikat',
        'success' => 'Berhasil',
    ][$status] ?? ucfirst(str_replace('_', ' ', (string) $status));
@endphp

<span
    {{ $attributes->merge([
        'class' => 'inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 font-label text-label-sm whitespace-nowrap '.($styles[$status] ?? 'border-outline-variant bg-surface-subtle text-on-surface-subtle'),
    ]) }}
>
    {{ $text }}
</span>
