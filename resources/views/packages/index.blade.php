@extends('layouts.app')
@section('title', __('pay.packages.title'))
@section('content')
<div class="container-x py-14">
    <div class="mx-auto max-w-2xl text-center">
        <h1 class="font-display text-4xl font-extrabold tracking-tight md:text-5xl">{{ __('pay.packages.h1') }}</h1>
        <p class="mt-4 text-body">{{ __('pay.packages.sub') }}</p>
    </div>

    <div class="mx-auto mt-8 max-w-xl rounded-2xl bg-white p-5 text-center shadow-soft">
        <p class="text-sm text-muted">{{ __('pay.packages.current') }}</p>
        @if ($current)
            <p class="mt-1 font-display text-xl font-bold">{{ $current->plan->name }}</p>
            <p class="text-sm text-body">{{ $current->ends_at ? __('pay.packages.until', ['date' => $current->ends_at->translatedFormat('j F Y')]) : __('pay.packages.unlimited') }}</p>
        @else
            <p class="mt-1 text-body">{{ __('pay.packages.current_free') }}</p>
        @endif
    </div>

    @if ($plans->isEmpty())
        <div class="empty-state mt-10"><strong>{{ __('landing.pricing_empty_t') }}</strong><span>{{ __('landing.pricing_empty_d') }}</span></div>
    @else
        <div class="mt-10 grid gap-5 {{ [1 => 'md:grid-cols-1', 2 => 'md:grid-cols-2', 3 => 'md:grid-cols-3'][min($plans->count(), 3)] }}">
            @foreach ($plans as $plan)
                @include('partials.plan-card', ['plan' => $plan, 'current' => $current?->plan])
            @endforeach
        </div>
    @endif
    <p class="mt-8 text-center text-sm text-muted">{{ __('pay.demo_banner') }}</p>
</div>
@endsection
