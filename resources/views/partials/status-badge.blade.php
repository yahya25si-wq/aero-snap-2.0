@php
    $k = $tx->statusKey();
    $cls = ['unpaid' => 'bg-[#EEF2F6] text-body', 'waiting' => 'bg-[#FFF3D6] text-[#8A5A00]', 'success' => 'bg-[#DDF5E9] text-[#14684A]', 'failed' => 'bg-[#FDECEF] text-[#A32144]', 'expired' => 'bg-[#EEF2F6] text-muted'][$k] ?? 'bg-sky text-brand';
@endphp
<span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ $cls }}">{{ $tx->statusLabel() }}</span>
