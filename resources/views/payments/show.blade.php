@extends('layouts.app')
@section('title', __('pay.show.title'))
@section('content')
@php
    $key = $tx->statusKey();
    $pending = $tx->status === 'pending';
    $isQris = $tx->payment_method === 'QRIS';
    $rp = 'Rp'.number_format($tx->amount, 0, ',', '.');
    $step = ['unpaid' => 1, 'waiting' => 2, 'success' => 3][$key] ?? ($key === 'failed' || $key === 'expired' ? 3 : 1);
@endphp
<div class="container-x max-w-5xl py-14">
    <a href="{{ route('payments.index') }}" class="text-sm font-semibold text-brand hover:underline">← {{ __('pay.show.history') }}</a>
    <div class="mt-3 flex flex-wrap items-center gap-3"><h1 class="font-display text-4xl font-extrabold tracking-tight">{{ __('pay.show.h1') }}</h1> @include('partials.status-badge', ['tx' => $tx])</div>

    @if ($demo)<div role="note" class="mt-6 rounded-2xl border-2 border-dashed border-[#E0A800] bg-[#FFF8E1] px-5 py-3 text-center text-sm font-bold text-[#7A5A00]">{{ __('pay.demo_banner') }}</div>@endif

    {{-- Hasil akhir --}}
    @if ($key === 'success')<div class="mt-6 rounded-2xl bg-[#DDF5E9] px-5 py-4 text-[#14684A]" role="status">{{ $tx->is_demo ? __('pay.show.done_success_demo') : __('pay.status.success') }} <a class="font-bold underline" href="{{ route('photobooth') }}">{{ __('pay.show.open_studio') }}</a></div>
    @elseif ($key === 'failed')<div class="mt-6 rounded-2xl bg-[#FDECEF] px-5 py-4 text-[#A32144]" role="alert">{{ __('pay.show.done_failed') }}</div>
    @elseif ($key === 'expired')<div class="mt-6 rounded-2xl bg-[#EEF2F6] px-5 py-4 text-body" role="alert">{{ __('pay.show.done_expired') }}</div>
    @elseif ($key === 'waiting')<div class="mt-6 rounded-2xl bg-[#FFF3D6] px-5 py-4 text-[#8A5A00]" role="status">{{ __('pay.show.waiting_note') }}</div>@endif

    <ol class="mt-8 flex gap-2" aria-label="{{ __('pay.show.status') }}">
        @foreach (__('pay.show.stepper') as $i => $label)
            <li class="flex-1 rounded-full px-3 py-2 text-center text-xs font-bold {{ $i + 1 <= $step ? 'bg-brand text-white' : 'bg-white text-muted' }}">{{ $label }}</li>
        @endforeach
    </ol>

    <div class="mt-8 grid gap-6 lg:grid-cols-[20rem_1fr]">
        <section class="h-fit rounded-[24px] bg-white p-6 shadow-soft">
            <dl class="space-y-3 text-sm">
                <div><dt class="text-muted">{{ __('pay.show.invoice') }}</dt><dd class="font-mono font-semibold">{{ $tx->invoice_number }}</dd></div>
                <div><dt class="text-muted">{{ __('pay.show.plan') }}</dt><dd class="font-semibold">{{ $tx->plan->name }}</dd></div>
                <div><dt class="text-muted">{{ __('pay.show.method') }}</dt><dd class="font-semibold">{{ $tx->payment_method }}{{ $info['bank'] ? ' · '.$info['bank'] : '' }}</dd></div>
                <div><dt class="text-muted">{{ __('pay.show.amount') }}</dt><dd class="font-display text-3xl font-extrabold">{{ $rp }}</dd></div>
                @if ($pending && $tx->expires_at)<div><dt class="text-muted">{{ __('pay.show.time_left') }}</dt><dd class="font-mono text-lg font-bold" data-countdown="{{ $tx->expires_at->toIso8601String() }}">--:--</dd></div>@endif
            </dl>
            @if ($tx->is_demo)<p class="mt-4 rounded-xl bg-[#FFF8E1] px-3 py-2 text-center text-xs font-bold text-[#7A5A00]">{{ __('pay.show.demo_tag') }}</p>@endif
        </section>

        <section class="space-y-6">
            @if ($pending)
                <div class="rounded-[24px] bg-white p-6 shadow-soft">
                    @if ($isQris)
                        <h2 class="font-display text-xl font-bold">{{ __('pay.show.qris_h') }}</h2>
                        <div class="mt-4 grid gap-6 sm:grid-cols-[14rem_1fr]">
                            <div>
                                <div class="rounded-2xl border border-mist bg-white p-3" data-qr="{{ $info['qr_payload'] }}" role="img" aria-label="{{ __('pay.show.qr_alt') }}"></div>
                                <p class="mt-2 rounded-lg bg-[#B4233F] px-2 py-2 text-center text-xs font-extrabold leading-4 text-white">{{ __('pay.show.qr_label') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-body">{{ __('pay.show.qr_note') }}</p>
                                <h3 class="mt-4 font-display font-bold">{{ __('pay.show.how_h') }}</h3>
                                <ol class="mt-2 list-decimal space-y-1 pl-5 text-sm text-body">@foreach (__('pay.show.qris_steps') as $s)<li>{{ $s }}</li>@endforeach</ol>
                            </div>
                        </div>
                    @else
                        <h2 class="font-display text-xl font-bold">{{ __('pay.show.bank_h', ['bank' => $info['bank']]) }}</h2>
                        <dl class="mt-4 space-y-4">
                            <div><dt class="text-sm text-muted">{{ __('pay.show.account_name') }}</dt><dd class="font-semibold">{{ $info['account_name'] }}</dd></div>
                            <div><dt class="text-sm text-muted">{{ __('pay.show.account_number') }}</dt>
                                <dd class="flex flex-wrap items-center gap-3"><span id="accNo" class="font-mono text-xl font-bold tracking-wider">{{ $info['account_number'] }}</span>
                                    <button type="button" class="btn btn-ghost btn-sm" data-copy="{{ $info['account_number'] }}">{{ __('pay.show.copy') }}</button></dd></div>
                            <div><dt class="text-sm text-muted">{{ __('pay.show.amount') }}</dt><dd class="font-semibold">{{ $rp }}</dd></div>
                        </dl>
                        <p class="mt-3 text-xs font-bold text-[#7A5A00]">{{ __('pay.show.demo_account_note') }}</p>
                        <h3 class="mt-5 font-display font-bold">{{ __('pay.show.how_h') }}</h3>
                        <ol class="mt-2 list-decimal space-y-1 pl-5 text-sm text-body">@foreach (__('pay.show.bank_steps') as $s)<li>{{ str_replace(':bank', $info['bank'], $s) }}</li>@endforeach</ol>
                    @endif

                    @if ($key === 'unpaid')
                        <form method="POST" action="{{ route('payments.confirm', $tx) }}" class="mt-6">@csrf<button class="btn btn-primary">{{ __('pay.show.i_paid') }}</button></form>
                    @endif
                </div>

                @if ($demo)
                    <div class="rounded-[24px] border-2 border-dashed border-air bg-sky/60 p-6">
                        <h2 class="font-display text-lg font-bold">{{ __('pay.show.sim_h') }}</h2>
                        <p class="mt-1 text-sm text-body">{{ __('pay.show.sim_d') }}</p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach (['success' => 'btn-primary', 'failed' => 'btn-ghost', 'expired' => 'btn-ghost'] as $r => $c)
                                <form method="POST" action="{{ route('payments.simulate', $tx) }}">@csrf<input type="hidden" name="result" value="{{ $r }}"><button class="btn btn-sm {{ $c }}">{{ __('pay.show.sim_'.$r) }}</button></form>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <div class="flex flex-wrap gap-3">
                    @if ($key === 'success')<a href="{{ route('photobooth') }}" class="btn btn-primary">{{ __('pay.show.open_studio') }}</a>
                    @else<a href="{{ route('packages.checkout', $tx->plan) }}" class="btn btn-primary">{{ __('pay.show.new_order') }}</a>@endif
                    <a href="{{ route('payments.index') }}" class="btn btn-ghost">{{ __('pay.show.history') }}</a>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
