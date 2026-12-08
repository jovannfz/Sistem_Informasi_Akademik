@props(['status'])

@php
    $badgeClasses = match ($status) {
        'Aktif', 'Disetujui' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'Lulus', 'Diproses' => 'bg-[#EFF4FF] text-[#155EEF] border-[#D1E0FF]',
        'Cuti' => 'bg-orange-50 text-orange-700 border-orange-200',
        'Menunggu' => 'bg-amber-50 text-amber-700 border-amber-200',
        'Ditolak' => 'bg-red-50 text-red-700 border-red-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {$badgeClasses}"]) }}>
    {{ $status }}
</span>
