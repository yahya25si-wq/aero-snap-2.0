{{-- Kartu paket dipakai di beranda dan halaman paket. Variabel: $plan, $cta (bool), $current (opsional: Plan aktif) --}}
@php
    $dark = $plan->is_popular;
    $isCurrent = isset($current) && $current && $current->id === $plan->id;
@endphp
<article class="relative flex flex-col rounded-[28px] p-8 {{ $dark ? 'bg-ink text-white shadow-lift' : 'bg-white shadow-soft' }}">
    @if ($dark)<span class="absolute right-6 top-6 rounded-full bg-air px-3 py-1 text-xs font-bold text-ink">{{ __('landing.popular') }}</span>@endif
    <h3 class="font-display text-2xl font-bold">{{ $plan->name }}</h3>
    <p class="mt-4 font-display text-4xl font-extrabold">Rp{{ number_format($plan->price, 0, ',', '.') }}
        <span class="text-base font-medium {{ $dark ? 'text-white/70' : 'text-muted' }}">{{ $plan->duration_days ? __('landing.per_days', ['n' => $plan->duration_days]) : __('landing.forever') }}</span></p>
    @if ($plan->description)<p class="mt-2 text-sm {{ $dark ? 'text-white/80' : 'text-body' }}">{{ $plan->description }}</p>@endif
    <ul class="mt-6 flex-1 space-y-3 text-sm">
        @foreach (($plan->features ?? []) as $feature)
            <li class="flex gap-2"><svg viewBox="0 0 20 20" class="mt-0.5 h-4 w-4 shrink-0 {{ $dark ? 'text-air' : 'text-brand' }}" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-7.5 7.5a1 1 0 01-1.4 0L3.3 9.7a1 1 0 111.4-1.4l3.8 3.8 6.8-6.8a1 1 0 011.4 0z" clip-rule="evenodd"/></svg><span>{{ $feature }}</span></li>
        @endforeach
    </ul>
    @if ($isCurrent)
        <span class="btn mt-8 cursor-default {{ $dark ? 'bg-white/15 text-white' : 'bg-sky text-brand' }}">{{ __('pay.packages.your_plan') }}</span>
    @else
        <a href="{{ $plan->price > 0 ? route('packages.checkout', $plan) : url('/photobooth') }}" class="btn mt-8 {{ $dark ? 'bg-white text-ink hover:bg-sky' : 'btn-primary' }}">{{ $plan->price > 0 ? __('pay.packages.subscribe') : __('landing.start_free') }}</a>
    @endif
</article>
