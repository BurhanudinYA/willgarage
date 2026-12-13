@props(['activeRole' => 'admin'])

@php
    $roleLabels = [
        'admin' => 'Owner / Admin',
        'service_advisor' => 'Service Advisor',
        'mechanic' => 'Mechanic',
        'customer' => 'Customer',
    ];

    $userNames = [
        'admin' => 'M. Wildan',
        'service_advisor' => 'Rio Haryanto',
        'mechanic' => 'Bilal Ibrahim',
        'customer' => 'Burhanudin Athallah',
    ];

    $currentRole = auth()->user()->role ?? $activeRole;
    $displayRole = $roleLabels[$currentRole] ?? 'Owner / Admin';
    $displayName = auth()->user()->name ?? ($userNames[$currentRole] ?? 'M.Wildan');

    $mainMenus = [
        [
            'label' => 'Homepage',
            'url' => route('homepage'),
            'active' => request()->routeIs('homepage'),
            'roles' => ['admin', 'service_advisor', 'mechanic', 'customer'],
        ],

        [
            'label' => 'Data Kendaraan',
            'url' => Route::has('vehicles.index') ? route('vehicles.index') : '#data-kendaraan',
            'active' => request()->routeIs('vehicles.*'),
            'roles' => ['admin', 'service_advisor', 'customer'],
        ],

        [
            'label' => 'Jadwal Service',
            'url' => Route::has('appointments.index') ? route('appointments.index') : '#jadwal-service',
            'active' => request()->routeIs('appointments.*'),
            'roles' => ['admin', 'service_advisor', 'mechanic', 'customer'],
        ],

        [
            'label' => 'Riwayat Service',
            'url' => Route::has('service-histories.index') ? route('service-histories.index') : '#riwayat-service',
            'active' => request()->routeIs('service-histories.*'),
            'roles' => ['admin', 'service_advisor', 'mechanic', 'customer'],
        ],

        [
            'label' => 'Layanan Service',
            'url' => Route::has('services.index') ? route('services.index') : '#layanan-service',
            'active' => request()->routeIs('service.*'),
            'roles' => ['admin', 'service_advisor', 'customer'],
        ],

        [
            'label' => 'Spareparts',
            'url' => Route::has('spareparts.index') ? route('spareparts.index') : '#spareparts',
            'active' => request()->routeIs('spareparts.*'),
            'roles' => ['admin', 'service_advisor', 'mechanic'],
        ],
    ];

    $financeMenus = [
        [
            'label' => 'Kasir',
            'url' => Route::has('cashier.index') ? route('cashier.index') : '#kasir',
            'active' => request()->routeIs('cashier.*'),
            'roles' => ['admin', 'service_advisor'],
        ],

        [
            'label' => 'Transaksi',
            'url' => Route::has('transactions.index') ? route('transactions.index') : '#transaksi',
            'active' => request()->routeIs('transactions.*'),
            'roles' => ['admin', 'service_advisor'],
        ],
    ];

    $systemMenus = [
        [
            'label' => 'User & Staff',
            'url' => Route::has('users.index') ? route('users.index') : '#user-staff',
            'active' => request()->routeIs('users.*'),
            'roles' => ['admin'],
        ],

        [
            'label' => 'About Us',
            'url' => Route::has('about') ? route('about') : '#about-us',
            'active' => request()->routeIs('about'),
            'roles' => ['admin', 'service_advisor', 'mechanic', 'customer'],
        ],
    ];

    $visibleFinanceMenus = array_filter($financeMenus, fn ($item) => in_array($currentRole, $item['roles']));
@endphp

<aside id="wgSidebar" class="wg-sidebar" aria-label="Navigasi Utama">
    <div class="wg-sidebar-top">
        <a href="{{ route('homepage') }}" class="wg-sidebar-brand">
            <img src="{{ asset('images/logo-wg-light.png') }}" alt="WillGarage Logo" class="wg-sidebar-logo">
        </a>
        <button type="button" id="wgSidebarClose" class="wg-sidebar-close d-lg-none" aria-label="Tutup Menu">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
            </svg>
        </button>
    </div>

    <div class="wg-sidebar-nav" data-lenis-prevent>
        <div class="wg-sidebar-group">
            <span class="wg-sidebar-heading">Main Menu</span>
            <ul class="wg-sidebar-list">
                @foreach ($mainMenus as $menu)
                    @if (in_array($currentRole, $menu['roles']))
                        <li>
                            <a href="{{ $menu['url'] }}" class="wg-sidebar-link {{ $menu['active'] ? 'is-active' : '' }}">
                                <span>{{ $menu['label'] }}</span>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>

        @if (count($visibleFinanceMenus) > 0)
            <div class="wg-sidebar-divider"></div>
            <div class="wg-sidebar-group">
                <span class="wg-sidebar-heading">Keuangan &amp; Operasional</span>
                <ul class="wg-sidebar-list">
                    @foreach ($visibleFinanceMenus as $menu)
                        <li>
                            <a href="{{ $menu['url'] }}" class="wg-sidebar-link {{ $menu['active'] ? 'is-active' : '' }}">
                                <span>{{ $menu['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="wg-sidebar-divider"></div>
            <div class="wg-sidebar-group">
                <span class="wg-sidebar-heading">Sistem</span>
                <ul class="wg-sidebar-list">
                    @foreach ($systemMenus as $menu)
                        @if (in_array($currentRole, $menu['roles']))
                            <li>
                                <a href="{{ $menu['url'] }}" class="wg-sidebar-link {{ $menu['active'] ? 'is-active' : '' }}">
                                    <span>{{ $menu['label'] }}</span>
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="wg-sidebar-footer">
        <div class="wg-user-profile">
            <a href="{{ Route::has('profile.index') ? route('profile.index') : (Route::has('profile.edit') ? route('profile.edit') : '#profile') }}" class="wg-user-profile-link d-flex align-items-center gap-2 text-decoration-none overflow-hidden" title="Lihat Profil">
                <div class="wg-user-avatar" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                        <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                    </svg>
                </div>
                <div class="wg-user-meta">
                    <div class="wg-user-name" title="{{ $displayName }}">{{ $displayName }}</div>
                    <div class="wg-user-role">{{ $displayRole }}</div>
                </div>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="wg-sidebar-logout-icon border-0 bg-transparent p-0" title="Sign Out" aria-label="Sign Out">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
                        <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>
<div id="wgSidebarBackdrop" class="wg-sidebar-backdrop"></div>
