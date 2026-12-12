<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'WillGarage')</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'WillGarage - Sistem Service Kendaraan')</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="{{ asset('css/willgarage.css') }}" rel="stylesheet">
        <link href="{{ asset('css/wg-motion.css') }}" rel="stylesheet">
        <link href="{{ asset('css/app-layout.css') }}" rel="stylesheet">

        @stack('styles')
    </head>
    <body class="wg-app-body">
        @php
            $resolvedRole = $activeRole ?? request()->query('role', auth()->user()->role ?? 'admin');
        @endphp

        <div class="wg-app-shell">
            <x-sidebar :activeRole="$resolvedRole" />

            <div class="wg-app-main-area">
                <x-topbar :activeRole="$resolvedRole" />

                <main class="wg-app-content">
                    @yield('content')
                </main>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
        <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
        <script type="module" src="{{ asset('js/wg-motion.js') }}"></script>
        <script src="{{ asset('js/app-layout.js') }}"></script>

        @stack('scripts')
    </body>
</html>
