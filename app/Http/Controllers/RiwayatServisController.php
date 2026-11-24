<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RiwayatServisController
{
    public function index(Request $request)
    {
        $riwayatDummy = collect([
            (object) [
                'no_spk'      => 'SPK-2026-1012',
                'time_label'  => '25 - 12.00',
                'plat'        => 'B 7 A',
                'mobil'       => 'Rolls-Royce Phantom',
                'mekanik'     => 'Bilal Ibrahim',
                'total_label' => '90.000.000',
                'status'      => 'LUNAS (TRANSFER)',
            ],
            (object) [
                'no_spk'      => 'SPK-2026-1013',
                'time_label'  => '24 - 14.30',
                'plat'        => 'B 48 CVK',
                'mobil'       => 'BMW M3 Touring',
                'mekanik'     => 'Rusdi Gunadi',
                'total_label' => '5.400.000',
                'status'      => 'LUNAS (TRANSFER)',
            ],
            (object) [
                'no_spk'      => 'SPK-2026-1014',
                'time_label'  => '23 - 09.15',
                'plat'        => 'B 51 AJA',
                'mobil'       => 'Subaru BRZ',
                'mekanik'     => 'Rahman',
                'total_label' => '7.350.000',
                'status'      => 'LUNAS (TRANSFER)',
            ],
            (object) [
                'no_spk'      => 'SPK-2026-1015',
                'time_label'  => '22 - 16.00',
                'plat'        => 'B 7777 GD',
                'mobil'       => 'Lamborghini Murcielago',
                'mekanik'     => 'Ridwansyah',
                'total_label' => '105.790.000',
                'status'      => 'LUNAS (TRANSFER)',
            ],
        ]);

        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        $filtered = $riwayatDummy->filter(function ($item) use ($search, $status) {
            $matchSearch = true;
            if ($search !== '') {
                $needle = mb_strtolower(preg_replace('/\s+/', ' ', $search));
                $spk = mb_strtolower((string) ($item->no_spk ?? ''));
                $plat = mb_strtolower(preg_replace('/\s+/', ' ', (string) ($item->plat ?? '')));
                $mobil = mb_strtolower((string) ($item->mobil ?? ''));
                $mekanik = mb_strtolower((string) ($item->mekanik ?? ''));

                $matchSearch = str_contains($spk, $needle)
                    || str_contains($plat, $needle)
                    || str_contains($mobil, $needle)
                    || str_contains($mekanik, $needle);
            }

            $matchStatus = true;
            if ($status !== '' && $status !== 'SEMUA') {
                $matchStatus = strtoupper((string) ($item->status ?? '')) === strtoupper($status);
            }

            return $matchSearch && $matchStatus;
        })->values();

        return view('riwayat-servis.riwayat', [
            'rows' => $filtered,
            'filters' => [
                'search' => $search,
                'status' => $status !== '' ? strtoupper($status) : 'SEMUA',
            ],
        ]);
    }
}