<footer class="mt-24 border-t border-mist bg-white">
    <div class="container-x grid gap-10 py-14 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
        <div>
            <p class="font-display text-xl font-extrabold">Aero<span class="text-brand">.Snap</span></p>
            <p class="mt-3 max-w-xs text-sm leading-6 text-body">{{ __('app.footer.tagline') }}</p>
        </div>
        <nav aria-label="{{ __('app.footer.product') }}" class="text-sm">
            <p class="font-display font-bold">{{ __('app.footer.product') }}</p>
            <ul class="mt-3 space-y-2 text-body">
                <li><a class="hover:text-brand" href="{{ url('/photobooth') }}">{{ __('app.nav.studio') }}</a></li>
                <li><a class="hover:text-brand" href="{{ url('/#frames') }}">{{ __('app.nav.frames') }}</a></li>
                <li><a class="hover:text-brand" href="{{ url('/#pricing') }}">{{ __('app.nav.pricing') }}</a></li>
                <li><a class="hover:text-brand" href="{{ url('/#faq') }}">{{ __('app.footer.faq') }}</a></li>
            </ul>
        </nav>
        <nav aria-label="{{ __('app.footer.company') }}" class="text-sm">
            <p class="font-display font-bold">{{ __('app.footer.company') }}</p>
            <ul class="mt-3 space-y-2 text-body">
                <li><a class="hover:text-brand" href="{{ url('/#about') }}">{{ __('app.nav.about') }}</a></li>
                <li><a class="hover:text-brand" href="{{ route('pages.contact') }}">{{ __('app.footer.contact') }}</a></li>
            </ul>
        </nav>
        <nav aria-label="{{ __('app.footer.legal') }}" class="text-sm">
            <p class="font-display font-bold">{{ __('app.footer.legal') }}</p>
            <ul class="mt-3 space-y-2 text-body">
                <li><a class="hover:text-brand" href="{{ route('pages.privacy') }}">{{ __('app.footer.privacy') }}</a></li>
                <li><a class="hover:text-brand" href="{{ route('pages.terms') }}">{{ __('app.footer.terms') }}</a></li>
            </ul>
        </nav>
    </div>
    <div class="border-t border-mist py-5 text-center text-xs text-muted">© {{ date('Y') }} Aero.Snap. {{ __('app.footer.rights') }}</div>
</footer>
