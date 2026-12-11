@extends('layouts.app')
@section('title', __('profile.title'))
@section('content')
@php $tierSlug = ['free', 'pro', 'premium'][$tier]; @endphp
<div class="container-x max-w-5xl py-14">
    <div class="flex flex-wrap items-center gap-4">
        <span class="grid h-16 w-16 place-items-center rounded-full bg-brand font-display text-2xl font-extrabold text-white">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
        <div><h1 class="font-display text-3xl font-extrabold tracking-tight">{{ $user->name }}</h1><p class="text-sm text-body">{{ $user->email }} · {{ $user->isAdmin() ? __('profile.role_admin') : __('profile.role_user') }}</p></div>
    </div>

    <div class="mt-10 grid gap-6 lg:grid-cols-2">
        <section class="rounded-[24px] bg-white p-6 shadow-soft">
            <h2 class="font-display text-xl font-bold">{{ __('profile.membership') }}</h2>
            <p class="mt-3 text-sm text-muted">{{ __('profile.active_plan') }}</p>
            <p class="font-display text-2xl font-extrabold">{{ __('tiers.'.$tierSlug) }}</p>
            @php $active = $subscriptions->first(fn ($s) => $s->status === 'active' && $s->starts_at <= now() && (! $s->ends_at || $s->ends_at > now())); @endphp
            <p class="text-sm text-body">{{ $active ? ($active->ends_at ? __('profile.expiry').' '.$active->ends_at->translatedFormat('j F Y') : __('profile.no_expiry')) : __('profile.free') }}</p>
            <h3 class="mt-6 font-display font-bold">{{ __('profile.history') }}</h3>
            @forelse ($subscriptions as $s)
                @php $st = $s->status !== 'active' || ($s->ends_at && $s->ends_at <= now()) ? 'expired' : ($s->starts_at > now() ? 'queued' : 'active'); @endphp
                <div class="mt-2 flex items-center justify-between rounded-xl bg-sky/60 px-3 py-2 text-sm"><span class="font-semibold">{{ $s->plan?->name }}</span><span class="text-body">{{ $s->starts_at->translatedFormat('j M Y') }} – {{ $s->ends_at?->translatedFormat('j M Y') ?? '∞' }} · {{ __('profile.st_'.$st) }}</span></div>
            @empty<p class="mt-2 text-sm text-muted">{{ __('profile.no_history') }}</p>@endforelse
            <p class="mt-5 text-sm text-body">{{ __('profile.photos') }}: <strong>{{ $photoCount }}</strong></p>
            <a href="{{ route('packages.index') }}" class="btn btn-primary btn-sm mt-4">{{ __('profile.see_plans') }}</a>
        </section>

        <section class="rounded-[24px] bg-white p-6 shadow-soft">
            <h2 class="font-display text-xl font-bold">{{ __('profile.account') }}</h2>
            <form method="POST" action="{{ route('profile.update') }}" class="mt-4 space-y-4">@csrf @method('PUT')
                <div><label class="text-sm font-semibold" for="name">{{ __('profile.name') }}</label><input id="name" name="name" class="text-input mt-1" value="{{ old('name', $user->name) }}" required>@error('name')<p class="mt-1 text-xs text-[#A32144]">{{ $message }}</p>@enderror</div>
                <div><label class="text-sm font-semibold" for="email">{{ __('profile.email') }}</label><input id="email" name="email" type="email" class="text-input mt-1" value="{{ old('email', $user->email) }}" required>@error('email')<p class="mt-1 text-xs text-[#A32144]">{{ $message }}</p>@enderror</div>
                <button class="btn btn-primary btn-sm">{{ __('profile.save') }}</button>
            </form>
            <div class="divider"></div>
            <h2 class="font-display text-xl font-bold">{{ __('profile.password_h') }}</h2>
            <form method="POST" action="{{ route('profile.password') }}" class="mt-4 space-y-4">@csrf @method('PUT')
                @foreach (['current_password' => 'current_pw', 'password' => 'new_pw', 'password_confirmation' => 'confirm_pw'] as $f => $l)
                    <div><label class="text-sm font-semibold" for="{{ $f }}">{{ __('profile.'.$l) }}</label><input id="{{ $f }}" name="{{ $f }}" type="password" class="text-input mt-1" autocomplete="{{ $f === 'current_password' ? 'current-password' : 'new-password' }}" required>@error($f)<p class="mt-1 text-xs text-[#A32144]">{{ $message }}</p>@enderror</div>
                @endforeach
                <button class="btn btn-ghost btn-sm">{{ __('profile.change_pw') }}</button>
            </form>
            <form method="POST" action="{{ route('logout') }}" class="mt-6">@csrf<button class="text-sm font-semibold text-[#B4233F] hover:underline">{{ __('profile.logout') }}</button></form>
        </section>
    </div>

    <section class="mt-6 rounded-[24px] bg-white p-6 shadow-soft">
        <div class="flex items-center justify-between"><h2 class="font-display text-xl font-bold">{{ __('profile.recent_tx') }}</h2><a class="text-sm font-semibold text-brand hover:underline" href="{{ route('payments.index') }}">{{ __('profile.see_all') }}</a></div>
        @forelse ($transactions as $tx)
            <a href="{{ route('payments.show', $tx) }}" class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-sky/60 px-4 py-3 text-sm hover:bg-mist/60"><span class="font-semibold">{{ $tx->plan?->name }} · Rp{{ number_format($tx->amount, 0, ',', '.') }}</span>@include('partials.status-badge', ['tx' => $tx])</a>
        @empty<p class="mt-3 text-sm text-muted">{{ __('profile.none') }}</p>@endforelse
    </section>
</div>
@endsection
