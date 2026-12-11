@extends('layouts.app')

@section('title', __('landing.title'))

@section('content')
<div data-landing>
<script type="application/json" id="landing-data">@json(['hero' => $hero, 'catalogUrl' => route('studio.catalog')])</script>

{{-- ============ HERO ============ --}}
<section class="relative overflow-hidden bg-[radial-gradient(56rem_34rem_at_85%_-8%,#CFE5FA,transparent_70%),radial-gradient(34rem_26rem_at_-5%_40%,rgb(247_201_217/.45),transparent_70%),radial-gradient(30rem_24rem_at_55%_110%,rgb(201_195_240/.5),transparent_70%)]">
    <div class="container-x grid items-center gap-12 py-14 lg:grid-cols-[1.25fr_.75fr] lg:py-24">
        <div>
            <h1 class="font-display text-[clamp(2.8rem,6.4vw,5.6rem)] font-extrabold leading-[.94] tracking-tight">
                {{ __('landing.hero_1') }}<br><span class="text-brand">{{ __('landing.hero_2') }}</span>
            </h1>
            <p class="mt-6 max-w-lg text-lg leading-8 text-body">{{ __('landing.hero_sub') }}</p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ url('/photobooth') }}" class="btn btn-primary px-7 py-4">{{ __('landing.cta_start') }}</a>
                <a href="#frames" class="btn btn-ghost px-7 py-4">{{ __('landing.cta_frames') }}</a>
            </div>
            <p class="mt-8 max-w-md text-sm leading-6 text-muted">{{ __('landing.hero_note', $stats) }}</p>
        </div>

        <div class="relative mx-auto w-fit pb-6">
            <div class="mx-auto h-5 w-[min(20rem,78vw)] rounded-full bg-ink shadow-lift"></div>
            <div id="heroStripHost" class="strip-drop mx-auto -mt-2 w-fit" style="--tilt:3deg">
                <div class="skeleton h-[28rem] w-[9.6rem] sm:h-[34rem] sm:w-[11.5rem]"></div>
            </div>
        </div>
    </div>
</section>

{{-- ============ KEUNGGULAN ============ --}}
<section id="features" class="container-x py-20">
    <h2 class="max-w-2xl font-display text-4xl font-extrabold tracking-tight md:text-5xl">{{ __('landing.why_h') }}</h2>
    <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach (__('landing.why') as $i => [$title, $text])
            <article class="rounded-[28px] p-7 {{ ['bg-white shadow-soft', 'bg-lavender/45', 'bg-white shadow-soft', 'bg-brand text-white'][$i] }}">
                <h3 class="font-display text-xl font-bold">{{ $title }}</h3>
                <p class="mt-2 text-sm leading-6 {{ $i === 3 ? 'text-white/85' : 'text-body' }}">{{ str_replace([':layouts', ':frames', ':stickers', ':filters'], [$stats['layouts'], $stats['frames'], $stats['stickers'], $stats['filters']], $text) }}</p>
            </article>
        @endforeach
    </div>
</section>

{{-- ============ CARA PAKAI ============ --}}
<section class="bg-white py-20">
    <div class="container-x">
        <h2 class="max-w-2xl font-display text-4xl font-extrabold tracking-tight md:text-5xl">{{ __('landing.how_h') }}</h2>
        <ol class="mt-12 grid gap-6 md:grid-cols-4">
            @foreach (__('landing.how') as $i => [$title, $text])
                <li class="relative">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-sky font-display text-lg font-extrabold text-brand">{{ $i + 1 }}</span>
                    <h3 class="mt-4 font-display text-xl font-bold">{{ $title }}</h3>
                    <p class="mt-1 text-sm leading-6 text-body">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ============ PRATINJAU HASIL ============ --}}
<section class="container-x py-20">
    <h2 class="max-w-2xl font-display text-4xl font-extrabold tracking-tight md:text-5xl">{{ __('landing.results_h') }}</h2>
    <p class="mt-3 max-w-xl text-body">{{ __('landing.results_sub') }}</p>
    <div data-demo="results" class="mt-10 flex flex-wrap items-end justify-center gap-8 rounded-[32px] bg-white p-8 shadow-soft">
        <div class="skeleton h-72 w-40"></div><div class="skeleton h-72 w-56"></div><div class="skeleton h-72 w-48"></div>
    </div>
</section>

{{-- ============ KOLEKSI BINGKAI ============ --}}
<section id="frames" class="bg-white py-20">
    <div class="container-x">
        <h2 class="max-w-2xl font-display text-4xl font-extrabold tracking-tight md:text-5xl">{{ __('landing.frames_h') }}</h2>
        <p class="mt-3 max-w-xl text-body">{{ __('landing.frames_sub') }}</p>
        <div class="mt-10 grid gap-8 lg:grid-cols-[18rem_1fr]">
            <div class="mx-auto w-full max-w-[18rem] text-center lg:mx-0">
                <div class="rounded-3xl bg-sky p-5"><canvas id="showCanvas" class="mx-auto h-auto max-h-[28rem] w-auto max-w-full rounded-[3px] shadow-lift" width="1" height="1" role="img" aria-label="{{ __('js.show_alt') }}"></canvas></div>
                <p id="showName" class="mt-4 font-display text-lg font-bold"></p>
                <p id="showNote" class="text-sm text-muted"></p>
                <a href="{{ url('/photobooth') }}" class="btn btn-primary btn-sm mt-4">{{ __('landing.frames_try') }}</a>
            </div>
            <div>
                <div id="showCats" class="chips"></div>
                <div id="showGrid" class="grid-tiles grid-cols-2 sm:!grid-cols-3 xl:!grid-cols-4"><div class="skeleton h-28"></div><div class="skeleton h-28"></div><div class="skeleton h-28"></div></div>
            </div>
        </div>
    </div>
</section>

{{-- ============ KOLEKSI STIKER ============ --}}
<section class="container-x py-20">
    <h2 class="max-w-2xl font-display text-4xl font-extrabold tracking-tight md:text-5xl">{{ __('landing.stickers_h') }}</h2>
    <p class="mt-3 max-w-xl text-body">{{ __('landing.stickers_sub', ['n' => $stats['stickers']]) }}</p>
    <div data-demo="sticker-wall" class="mt-10 grid grid-cols-4 gap-3 sm:grid-cols-6 lg:grid-cols-10"><div class="skeleton h-20"></div><div class="skeleton h-20"></div><div class="skeleton h-20"></div><div class="skeleton h-20"></div></div>
</section>

{{-- ============ FITUR EDITOR ============ --}}
<section class="bg-white py-20">
    <div class="container-x">
        <h2 class="max-w-2xl font-display text-4xl font-extrabold tracking-tight md:text-5xl">{{ __('landing.editor_h') }}</h2>
        <div class="mt-12 grid gap-x-10 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (__('landing.editor') as [$title, $text])
                <div class="flex gap-4">
                    <svg viewBox="0 0 20 20" class="mt-1 h-5 w-5 shrink-0 text-brand" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-7.5 7.5a1 1 0 01-1.4 0L3.3 9.7a1 1 0 111.4-1.4l3.8 3.8 6.8-6.8a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
                    <div><h3 class="font-display text-lg font-bold">{{ $title }}</h3><p class="mt-1 text-sm leading-6 text-body">{{ $text }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ HARGA PAKET ============ --}}
<section id="pricing" class="container-x py-20">
    <h2 class="max-w-2xl font-display text-4xl font-extrabold tracking-tight md:text-5xl">{{ __('landing.pricing_h') }}</h2>
    @if ($plans->isEmpty())
        <div class="empty-state mt-10"><strong>{{ __('landing.pricing_empty_t') }}</strong><span>{{ __('landing.pricing_empty_d') }}</span></div>
    @else
        <div class="mt-12 grid gap-5 {{ [1 => 'md:grid-cols-1', 2 => 'md:grid-cols-2', 3 => 'md:grid-cols-3'][min($plans->count(), 3)] }}">
            @foreach ($plans as $plan)
                @include('partials.plan-card', ['plan' => $plan, 'cta' => true])
            @endforeach
        </div>
    @endif
</section>

{{-- ============ TESTIMONI ============ --}}
<section class="container-x py-12">
    <h2 class="font-display text-3xl font-extrabold tracking-tight md:text-4xl">{{ __('landing.testi_h') }}</h2>
    @if ($testimonials->isEmpty())
        <div class="empty-state mt-8"><strong>{{ __('landing.testi_empty_t') }}</strong><span>{{ __('landing.testi_empty_d') }}</span></div>
    @else
        <div class="mt-8 grid gap-4 md:grid-cols-3">
            @foreach ($testimonials as $t)
                <figure class="rounded-3xl bg-white p-6 shadow-soft">
                    <blockquote class="leading-7 text-body">“{{ $t->quote }}”</blockquote>
                    <figcaption class="mt-4 text-sm font-semibold">{{ $t->name }}</figcaption>
                </figure>
            @endforeach
        </div>
    @endif
</section>

{{-- ============ FAQ ============ --}}
<section id="faq" class="container-x max-w-3xl py-20">
    <h2 class="font-display text-3xl font-extrabold tracking-tight md:text-4xl">{{ __('landing.faq_h') }}</h2>
    <div class="mt-8 divide-y divide-mist rounded-3xl bg-white px-6 shadow-soft">
        @foreach (__('landing.faq') as [$q, $a])
            <details class="faq py-5">
                <summary class="flex items-center justify-between gap-4 font-display text-lg font-bold"><span>{{ $q }}</span><span class="plus grid h-8 w-8 shrink-0 place-items-center rounded-full bg-sky text-brand" aria-hidden="true">+</span></summary>
                <p class="mt-3 leading-7 text-body">{{ $a }}</p>
            </details>
        @endforeach
    </div>
</section>

{{-- ============ TENTANG ============ --}}
<section id="about" class="container-x max-w-3xl py-12 text-center">
    <h2 class="font-display text-3xl font-extrabold tracking-tight md:text-4xl">{{ __('landing.about_h') }}</h2>
    <p class="mt-4 leading-8 text-body">{{ __('landing.about_p') }}</p>
    <a href="{{ url('/photobooth') }}" class="btn btn-primary mt-8 px-7 py-4">{{ __('landing.cta_start') }}</a>
</section>
</div>
@endsection
