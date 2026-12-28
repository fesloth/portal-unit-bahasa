@php
    $status = $status ?? 'Tersedia';
    $styles = [
        'Tersedia' => 'bg-success-container text-on-success-container',
        'Kuota Terbatas' => 'bg-warning-container text-on-warning-container',
        'Penuh' => 'bg-error-container text-on-error-container',
        'Ditutup' => 'bg-surface-container text-on-surface-variant',
    ];
    $badgeClass = $styles[$status] ?? $styles['Ditutup'];
@endphp

<span role="status" class="badge {{ $badgeClass }}">{{ $status }}</span>
