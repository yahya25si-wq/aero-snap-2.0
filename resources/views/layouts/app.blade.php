<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="
    description" content="@yield('description', __('app.description'))">
    <meta name="theme-color" content="#EAF4FF">
    <title>@yield('title', __('app.title_default'))</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen @yield('body_class')">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[100] focus:rounded-full focus:bg-white focus:px-4 focus:py-2">{{ __('app.skip') }}</a>

    @include('partials.nav')

    <main id="main">
        @yield('content')
    </main>

    @hasSection('hide_footer')
    @else
        @include('partials.footer')
    @endif

    <script>window.__t = @json(__('js'));</script>
    <div id="toastRegion" class="toast-region" aria-live="polite"></div>

    @if (session('success'))
        <script>window.__flash = {type: 'success', message: @json(session('success'))};</script>
    @elseif (session('error'))
        <script>window.__flash = {type: 'error', message: @json(session('error'))};</script>
    @endif
    @stack('scripts')
</body>
</html>
