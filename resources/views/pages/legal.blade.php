@extends('layouts.app')
@section('title', $title.' — Aero.Snap')
@section('content')
<div class="container-x max-w-3xl py-16">
    <h1 class="font-display text-4xl font-extrabold tracking-tight md:text-5xl">{{ $title }}</h1>
    @isset($updated)<p class="mt-2 text-sm text-muted">{{ __('pages.updated', ['date' => $updated]) }}</p>@endisset
    <div class="mt-10 space-y-8">
        @foreach ($sections as $heading => $body)
            <section>
                <h2 class="font-display text-xl font-bold">{{ $heading }}</h2>
                @foreach ((array) $body as $p)<p class="mt-2 leading-7 text-body">{{ $p }}</p>@endforeach
            </section>
        @endforeach
    </div>
</div>
@endsection
