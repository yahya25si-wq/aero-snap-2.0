@php
    $links = [
        [__('app.nav.home'), url('/'), request()->is('/')],
        [__('app.nav.features'), url('/#features'), false],
        [__('app.nav.studio'), url('/photobooth'), request()->is('photobooth', 'studio')],
        [__('app.nav.frames'), url('/#frames'), false],
        [__('app.nav.pricing'), url('/#pricing'), request()->routeIs('packages.*', 'payments.*')],
        [__('app.nav.about'), url('/#about'), false],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-mist/70 bg-white/85 backdrop-blur-md">
    <div class="container-x flex h-[4.25rem] items-center justify-between gap-4">

        <!-- LOGO AERO.SNAP -->
        <a href="{{ url('/') }}"
            class="flex shrink-0 items-center"
            aria-label="{{ __('app.home_aria') }}">

            <img
                src="{{ asset('images/aero-snap-logo.webp.png') }}"
                alt="Logo Aero.Snap"
                class="h-14 w-auto max-w-[150px] object-contain"
            >
        </a>

        <!-- DESKTOP NAVIGATION -->
        <nav class="hidden items-center gap-6 lg:flex"
            aria-label="{{ __('app.primary_nav') }}">

            @foreach ($links as [$label, $href, $active])
                <a href="{{ $href }}"
                    class="nav-link"
                    @if ($active) aria-current="page" @endif>
                    {{ $label }}
                </a>
            @endforeach

        </nav>

        <!-- USER MENU -->
        <div class="hidden items-center gap-2 lg:flex">

            @auth
                <details class="relative">

                    <summary class="flex cursor-pointer list-none items-center gap-2 rounded-full border border-mist bg-white py-1 pl-1 pr-3 text-sm font-semibold [&::-webkit-details-marker]:hidden">

                        <span class="grid h-8 w-8 place-items-center rounded-full bg-brand text-white">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </span>

                        <span class="max-w-[8rem] truncate">
                            {{ auth()->user()->name }}
                        </span>

                    </summary>

                    <div class="absolute right-0 mt-2 w-56 rounded-2xl border border-mist bg-white p-2 shadow-lift">

                        <p class="truncate px-3 py-2 text-xs text-muted">
                            {{ auth()->user()->email }}
                        </p>

                        <a href="{{ route('profile.show') }}"
                            class="block rounded-xl px-3 py-2 text-sm font-medium hover:bg-sky">
                            {{ __('app.nav.profile') }}
                        </a>

                        <a href="{{ route('packages.index') }}"
                            class="block rounded-xl px-3 py-2 text-sm font-medium hover:bg-sky">
                            {{ __('app.nav.membership') }}
                        </a>

                        <a href="{{ route('payments.index') }}"
                            class="block rounded-xl px-3 py-2 text-sm font-medium hover:bg-sky">
                            {{ __('app.nav.payments') }}
                        </a>

                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                                class="block rounded-xl px-3 py-2 text-sm font-medium hover:bg-sky">
                                {{ __('app.nav.admin') }}
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                class="w-full rounded-xl px-3 py-2 text-left text-sm font-medium text-[#b4233f] hover:bg-[#fdecef]">
                                {{ __('app.nav.logout') }}
                            </button>
                        </form>

                    </div>

                </details>

            @else

                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">
                    {{ __('app.nav.login') }}
                </a>

                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                    {{ __('app.nav.register') }}
                </a>

            @endauth

        </div>

        <!-- MOBILE MENU BUTTON -->
        <button type="button"
            class="grid h-10 w-10 place-items-center rounded-full border border-mist bg-white lg:hidden"
            data-nav-toggle
            aria-expanded="false"
            aria-controls="mobileNav"
            aria-label="{{ __('app.open_menu') }}">

            <svg viewBox="0 0 20 20"
                width="18"
                height="18"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round">

                <path d="M3 6h14M3 10h14M3 14h14"/>

            </svg>

        </button>

    </div>

    <!-- MOBILE NAVIGATION -->
    <div id="mobileNav" hidden class="border-t border-mist bg-white lg:hidden">

        <div class="container-x grid gap-1 py-3">

            @foreach ($links as [$label, $href, $active])
                <a href="{{ $href }}"
                    class="rounded-xl px-3 py-2.5 text-sm font-semibold hover:bg-sky"
                    @if ($active) aria-current="page" @endif>
                    {{ $label }}
                </a>
            @endforeach

            <div class="mt-2 flex gap-2 border-t border-mist pt-3">

                @auth

                    <a href="{{ route('packages.index') }}"
                        class="btn btn-ghost btn-sm flex-1">
                        {{ __('app.nav.profile') }}
                    </a>

                    <form method="POST"
                        action="{{ route('logout') }}"
                        class="flex-1">

                        @csrf

                        <button type="submit" class="btn btn-primary btn-sm w-full">
                            {{ __('app.nav.logout') }}
                        </button>

                    </form>

                @else

                    <a href="{{ route('login') }}"
                        class="btn btn-ghost btn-sm flex-1">
                        {{ __('app.nav.login') }}
                    </a>

                    <a href="{{ route('register') }}"
                        class="btn btn-primary btn-sm flex-1">
                        {{ __('app.nav.register') }}
                    </a>

                @endauth

            </div>

        </div>

    </div>

</header>
