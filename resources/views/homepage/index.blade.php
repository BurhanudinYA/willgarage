@extends('layouts.app')

@section('title', 'Homepage - WillGarage')

@push('styles')
    <link href="{{ asset('css/homepage.css') }}" rel="stylesheet">
@endpush

@section('content')
    {{-- Preview Switcher Sementara untuk Cek Tampilan 4 Role RBAC --}}
    <div class="wg-role-preview-bar" data-wg-reveal>
        <span class="wg-role-preview-label">Preview Tampilan Role (RBAC):</span>
        <div class="wg-role-preview-pills">
            <a href="{{ route('homepage.index', ['role' => 'admin']) }}" class="wg-role-pill {{ $activeRole === 'admin' ? 'is-active' : '' }}">Owner / Admin</a>
            <a href="{{ route('homepage.index', ['role' => 'service_advisor']) }}" class="wg-role-pill {{ $activeRole === 'service_advisor' ? 'is-active' : '' }}">Service Advisor</a>
            <a href="{{ route('homepage.index', ['role' => 'mechanic']) }}" class="wg-role-pill {{ $activeRole === 'mechanic' ? 'is-active' : '' }}">Mechanic</a>
            <a href="{{ route('homepage.index', ['role' => 'customer']) }}" class="wg-role-pill {{ $activeRole === 'customer' ? 'is-active' : '' }}">Customer</a>
        </div>
    </div>

    {{-- Welcome Banner --}}
    <section class="wg-welcome-banner" data-wg-reveal>
        <div>
            <span class="wg-overview-badge">{{ $dashboard['badge'] }}</span>
            <h1 class="wg-welcome-title">{{ $dashboard['greeting'] }}</h1>
            <p class="wg-welcome-subtitle">{{ $dashboard['subtitle'] }}</p>
        </div>

        <div class="wg-banner-actions">
            @foreach ($dashboard['actions'] as $action)
                <a href="{{ $action['url'] }}" class="wg-banner-btn">
                    @if ($action['icon'] === 'plus')
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
                        </svg>
                    @elseif ($action['icon'] === 'calendar')
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                        </svg>
                    @endif
                    <span>{{ $action['label'] }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 4 Stat Cards --}}
    <section class="wg-stats-grid" data-wg-reveal>
        @foreach ($dashboard['stats'] as $stat)
            <article class="wg-stat-card">
                <div>
                    <div class="wg-stat-label">{{ $stat['label'] }}</div>
                    <div class="wg-stat-value {{ $stat['is_currency'] ? 'is-currency' : '' }}">
                        {{ $stat['value'] }}
                    </div>
                </div>

                @if ($stat['icon'] === 'car')
                    <div class="wg-stat-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="38" height="38" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M4 9a1 1 0 1 1-2 0 1 1 0 0 1 2 0m10 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0M6 8a1 1 0 0 0 0 2h4a1 1 0 1 0 0-2zM4.862 4.276 3.906 6.19a.51.51 0 0 0 .497.731c.91-.073 2.35-.17 3.597-.17s2.688.097 3.597.17a.51.51 0 0 0 .497-.731l-.956-1.913A.5.5 0 0 0 10.691 4H5.309a.5.5 0 0 0-.447.276"/>
                            <path d="M2.52 3.515A2.5 2.5 0 0 1 4.82 2h6.362c1 0 1.904.596 2.298 1.515l.792 1.848c.075.175.21.319.38.404.5.25.855.715.965 1.262l.335 1.679q.05.242.049.49v.413c0 .814-.39 1.543-1 1.997V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.338c-1.292.048-2.745.088-4 .088s-2.708-.04-4-.088V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.892c-.61-.454-1-1.183-1-1.997v-.413a2.5 2.5 0 0 1 .049-.49l.335-1.68c.11-.546.465-1.012.964-1.261a.8.8 0 0 0 .381-.404l.792-1.848ZM4.82 3a1.5 1.5 0 0 0-1.379.91l-.792 1.847a1.8 1.8 0 0 1-.853.904.8.8 0 0 0-.43.564L1.03 8.904a1.5 1.5 0 0 0-.03.294v.413c0 .796.62 1.448 1.408 1.484 1.555.07 3.786.155 5.592.155s4.037-.084 5.592-.155A1.48 1.48 0 0 0 15 9.611v-.413q0-.148-.03-.294l-.335-1.68a.8.8 0 0 0-.43-.563 1.8 1.8 0 0 1-.853-.904l-.792-1.848A1.5 1.5 0 0 0 11.18 3z"/>
                        </svg>
                    </div>
                @elseif ($stat['icon'] === 'calendar')
                    <div class="wg-stat-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                            <path d="M6.445 11.688V6.354h-.633A13 13 0 0 0 4.5 7.16v.695c.375-.257.969-.62 1.258-.777h.012v4.61zm1.188-1.305c.047.64.594 1.406 1.703 1.406 1.258 0 2-1.066 2-2.871 0-1.934-.781-2.668-1.953-2.668-.926 0-1.797.672-1.797 1.809 0 1.16.824 1.77 1.676 1.77.746 0 1.23-.376 1.383-.79h.027c-.004 1.316-.461 2.164-1.305 2.164-.664 0-1.008-.45-1.05-.82zm2.953-2.317c0 .696-.559 1.18-1.184 1.18-.601 0-1.144-.383-1.144-1.2 0-.823.582-1.21 1.168-1.21.633 0 1.16.398 1.16 1.23"/>
                        </svg>
                    </div>
                @endif
            </article>
        @endforeach
    </section>

    {{-- Middle Section: Grafik / Ringkasan Operasional + Pit Ready --}}
    <section class="wg-middle-grid" data-wg-reveal>
        <div class="wg-panel-card">
            <h2 class="wg-panel-title">{{ $dashboard['middle_title'] }}</h2>

            @if ($dashboard['middle_type'] === 'revenue_chart')
                <div class="wg-chart-bars">
                    @foreach ($dashboard['chart_bars'] as $bar)
                        <div class="wg-chart-col" title="{{ $bar['day'] }}: {{ $bar['amount'] }}">
                            <div class="wg-chart-track">
                                <div class="wg-chart-fill" style="height: {{ $bar['percentage'] }}%;"></div>
                            </div>
                            <span class="wg-chart-day">{{ $bar['day'] }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="wg-role-summary-list">
                    @foreach ($dashboard['operational_items'] as $item)
                        <div class="wg-role-summary-item">
                            <div>
                                <div class="wg-role-summary-title">{{ $item['title'] }}</div>
                                <div class="wg-role-summary-desc">{{ $item['desc'] }}</div>
                            </div>
                            <span class="wg-role-summary-badge">{{ $item['badge'] }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <aside class="wg-pit-ready-card">
            <h2 class="wg-pit-ready-title">Pit Ready</h2>
            <div class="wg-pit-ready-number">{{ $dashboard['pit_ready'] }}</div>
        </aside>
    </section>

    {{-- Pit Workshop Table --}}
    <section class="wg-table-card" data-wg-reveal>
        <h2 class="wg-table-title">{{ $dashboard['table_title'] }}</h2>

        <div class="table-responsive">
            <table class="wg-workshop-table">
                <thead>
                    <tr>
                        <th>No. Pit</th>
                        <th>Plat Nomor</th>
                        <th>Kendaraan</th>
                        <th>Pemilik</th>
                        <th>Mekanik</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dashboard['table_rows'] as $row)
                        <tr>
                            <td>{{ $row['pit_no'] }}</td>
                            <td>{{ $row['license_plate'] }}</td>
                            <td>{{ $row['vehicle'] }}</td>
                            <td>{{ $row['owner'] }}</td>
                            <td>{{ $row['mechanic'] }}</td>
                            <td>
                                <span class="wg-status-text {{ $row['status'] === 'Selesai' ? 'is-done' : ($row['status'] === 'Menunggu' ? 'is-waiting' : '') }}">
                                    {{ $row['status'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
