@extends('layouts.app')
@section('title', __('pay.checkout.title'))
@section('content')
<div class="container-x max-w-5xl py-14">
    <a href="{{ route('packages.index') }}" class="text-sm font-semibold text-brand hover:underline">← {{ __('pay.checkout.back') }}</a>
    <h1 class="mt-3 font-display text-4xl font-extrabold tracking-tight">{{ __('pay.checkout.h1') }}</h1>

    <div role="note" class="mt-6 rounded-2xl border-2 border-dashed border-[#E0A800] bg-[#FFF8E1] px-5 py-3 text-center text-sm font-bold text-[#7A5A00]">{{ __('pay.demo_banner') }}</div>

    <form method="POST" action="{{ route('packages.store', $plan) }}" class="mt-8 grid gap-8 lg:grid-cols-[1fr_20rem]" id="checkoutForm">
        @csrf
        <div class="space-y-4">
            @error('payment_method')<p class="rounded-xl bg-[#FDECEF] px-4 py-3 text-sm text-[#A32144]" role="alert">{{ $message }}</p>@enderror
            @error('bank_code')<p class="rounded-xl bg-[#FDECEF] px-4 py-3 text-sm text-[#A32144]" role="alert">{{ $message }}</p>@enderror

            <label class="choice bg-white p-5">
                <input type="radio" name="payment_method" value="qris" @checked(old('payment_method') === 'qris') required>
                <span class="choice-body"><strong class="font-display text-lg">{{ __('pay.checkout.qris') }}</strong><small>{{ __('pay.checkout.qris_d') }}</small></span>
            </label>

            <div class="space-y-3 rounded-[18px] bg-white p-5">
                <label class="choice border-0 p-0">
                    <input type="radio" name="payment_method" value="bank" @checked(old('payment_method') === 'bank')>
                    <span class="choice-body"><strong class="font-display text-lg">{{ __('pay.checkout.bank') }}</strong><small>{{ __('pay.checkout.bank_d') }}</small></span>
                </label>
                <fieldset id="bankList" class="grid grid-cols-2 gap-2 sm:grid-cols-3" aria-label="{{ __('pay.checkout.choose_bank') }}">
                    @foreach ($banks as $code => $label)
                        <label class="choice justify-center py-3 text-center"><input type="radio" name="bank_code" value="{{ $code }}" class="sr-only" @checked(old('bank_code') === $code)><span class="font-semibold">{{ $label }}</span></label>
                    @endforeach
                </fieldset>
            </div>
        </div>

        <aside class="h-fit rounded-[24px] bg-white p-6 shadow-soft">
            <h2 class="font-display text-xl font-bold">{{ __('pay.checkout.summary') }}</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-muted">{{ __('pay.checkout.plan') }}</dt><dd class="font-semibold">{{ $plan->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">{{ __('pay.checkout.duration') }}</dt><dd class="font-semibold">{{ $plan->duration_days ? __('pay.checkout.days', ['n' => $plan->duration_days]) : __('pay.packages.unlimited') }}</dd></div>
                <div class="flex justify-between border-t border-mist pt-3 text-base"><dt class="font-semibold">{{ __('pay.checkout.total') }}</dt><dd class="font-display text-xl font-extrabold">Rp{{ number_format($plan->price, 0, ',', '.') }}</dd></div>
            </dl>
            <button class="btn btn-primary mt-6 w-full">{{ __('pay.checkout.continue') }}</button>
        </aside>
    </form>
</div>
@endsection
