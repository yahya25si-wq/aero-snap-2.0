@extends('layouts.app')
@section('title', __('pay.history.title'))
@section('content')
<div class="container-x max-w-5xl py-14">
    <h1 class="font-display text-4xl font-extrabold tracking-tight">{{ __('pay.history.h1') }}</h1>
    <p class="mt-2 text-sm text-muted">{{ __('pay.history.demo_note') }}</p>

    @if ($transactions->isEmpty())
        <div class="empty-state mt-8"><strong>{{ __('pay.history.empty_t') }}</strong><span>{{ __('pay.history.empty_d') }}</span><a class="btn btn-primary btn-sm mt-3" href="{{ route('packages.index') }}">{{ __('pay.history.choose_plan') }}</a></div>
    @else
        <div class="mt-8 overflow-x-auto rounded-[24px] bg-white shadow-soft">
            <table class="w-full min-w-[40rem] text-left text-sm">
                <thead class="border-b border-mist text-xs uppercase text-muted"><tr>
                    @foreach (['id', 'plan', 'date', 'amount', 'method', 'status'] as $c)<th scope="col" class="px-5 py-4 font-semibold">{{ __('pay.history.'.$c) }}</th>@endforeach<th class="px-5 py-4"><span class="sr-only">{{ __('pay.history.detail') }}</span></th>
                </tr></thead>
                <tbody class="divide-y divide-sky">
                @foreach ($transactions as $tx)
                    <tr>
                        <td class="px-5 py-4 font-mono text-xs">{{ $tx->invoice_number ?? '#'.$tx->id }}</td>
                        <td class="px-5 py-4 font-semibold">{{ $tx->plan?->name }}</td>
                        <td class="px-5 py-4 text-body">{{ $tx->created_at->translatedFormat('j M Y, H:i') }}</td>
                        <td class="px-5 py-4">Rp{{ number_format($tx->amount, 0, ',', '.') }}</td>
                        <td class="px-5 py-4">{{ $tx->payment_method }}{{ $tx->is_demo ? ' · '.__('pay.show.demo_tag') : '' }}</td>
                        <td class="px-5 py-4">@include('partials.status-badge', ['tx' => $tx])</td>
                        <td class="px-5 py-4 text-right"><a class="font-semibold text-brand hover:underline" href="{{ route('payments.show', $tx) }}">{{ __('pay.history.detail') }}</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection
