<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HomepageController extends Controller
{
    public function index(Request $request): View
    {
        $allowedRoles = ['admin', 'service_advisor', 'mechanic', 'customer'];
        $requestedRole = $request->query('role', auth()->user()->role ?? 'admin');
        $activeRole = in_array($requestedRole, $allowedRoles, true) ? $requestedRole : 'admin';

        $roleDashboardData = $this->getDashboardPresentationData($activeRole);

        return view('homepage.index', [
            'activeRole' => $activeRole,
            'dashboard' => $roleDashboardData,
        ]);
    }

    private function getDashboardPresentationData(string $role): array
    {
        $pitWorkshopRows = [
            [
                'pit_no' => 'P-01',
                'license_plate' => 'B  7  A',
                'vehicle' => 'Rolls-Royce Phantom',
                'owner' => 'Burhanudin Athallah',
                'mechanic' => 'Bilal Ibrahim',
                'status' => 'Dalam Pengerjaan',
            ],
            [
                'pit_no' => 'P-02',
                'license_plate' => 'B  48  CVK',
                'vehicle' => 'BMW M3 Touring',
                'owner' => 'Catherina',
                'mechanic' => 'Rusdi Gunadi',
                'status' => 'Dalam Pengerjaan',
            ],
            [
                'pit_no' => 'P-03',
                'license_plate' => 'B  51  AJA',
                'vehicle' => 'Subaru BRZ',
                'owner' => 'Ziko Harnadi',
                'mechanic' => 'Rahman',
                'status' => 'Dalam Pengerjaan',
            ],
            [
                'pit_no' => 'P-04',
                'license_plate' => 'B  7777  GD',
                'vehicle' => 'Lamborghini Murcielago',
                'owner' => 'Dipo Dwiki',
                'mechanic' => 'Ridwansyah',
                'status' => 'Dalam Pengerjaan',
            ],
        ];

        $weeklyRevenueChart = [
            ['day' => 'Senin', 'percentage' => 22, 'amount' => 'Rp 4.200.000'],
            ['day' => 'Selasa', 'percentage' => 45, 'amount' => 'Rp 6.800.000'],
            ['day' => 'Rabu', 'percentage' => 12, 'amount' => 'Rp 2.500.000'],
            ['day' => 'Kamis', 'percentage' => 24, 'amount' => 'Rp 4.500.000'],
            ['day' => 'Jum\'at', 'percentage' => 48, 'amount' => 'Rp 7.100.000'],
            ['day' => 'Sabtu', 'percentage' => 62, 'amount' => 'Rp 9.400.000'],
            ['day' => 'Minggu', 'percentage' => 68, 'amount' => 'Rp 10.500.000'],
        ];

        return match ($role) {
            'service_advisor' => [
                'badge' => 'Operasional Bengkel Hari Ini',
                'greeting' => 'Welcome Back Again, Rizky',
                'subtitle' => 'Ada 8 antrean service menunggu verifikasi & penugasan mekanik',
                'actions' => [
                    ['label' => 'Transaksi Baru', 'icon' => 'plus', 'url' => '#transaksi-baru'],
                    ['label' => 'Booking Service', 'icon' => 'calendar', 'url' => '#booking-service'],
                ],
                'stats' => [
                    ['label' => 'Total Kendaraan', 'value' => '384', 'icon' => 'car', 'is_currency' => false],
                    ['label' => 'Booking Hari Ini', 'value' => '17', 'icon' => 'calendar', 'is_currency' => false],
                    ['label' => 'Transaksi Hari Ini', 'value' => '7', 'icon' => null, 'is_currency' => false],
                    ['label' => 'Menunggu Verifikasi', 'value' => '5', 'icon' => null, 'is_currency' => false],
                ],
                'middle_type' => 'operational_list',
                'middle_title' => 'Antrean Operasional Service Advisor',
                'operational_items' => [
                    ['title' => 'Verifikasi Booking Masuk', 'desc' => '5 kendaraan menunggu konfirmasi jadwal & keluhan awal', 'badge' => '5 Menunggu'],
                    ['title' => 'Penugasan Mekanik & Pit', 'desc' => '4 pit aktif terisi penuh, estimasi selesai 45 menit lagi', 'badge' => '4 Pit Aktif'],
                    ['title' => 'Siap Checkout Kasir', 'desc' => '2 kendaraan selesai dikerjakan dan menunggu cetak nota', 'badge' => '2 Siap Bayar'],
                ],
                'pit_ready' => 0,
                'table_title' => 'Pit Workshop',
                'table_rows' => $pitWorkshopRows,
            ],

            'mechanic' => [
                'badge' => 'Antrean Kerja Mekanik',
                'greeting' => 'Welcome Back Again, Bilal',
                'subtitle' => 'Kamu memiliki 2 kendaraan dalam antrean pengerjaan hari ini',
                'actions' => [
                    ['label' => 'Jadwal Tugas Saya', 'icon' => 'calendar', 'url' => '#jadwal-tugas'],
                ],
                'stats' => [
                    ['label' => 'Tugas Hari Ini', 'value' => '4', 'icon' => 'car', 'is_currency' => false],
                    ['label' => 'Sedang Dikerjakan', 'value' => '1', 'icon' => 'calendar', 'is_currency' => false],
                    ['label' => 'Selesai Hari Ini', 'value' => '2', 'icon' => null, 'is_currency' => false],
                    ['label' => 'Pit Bertugas', 'value' => 'P-01', 'icon' => null, 'is_currency' => false],
                ],
                'middle_type' => 'operational_list',
                'middle_title' => 'Detail Work Order Aktif Saya',
                'operational_items' => [
                    ['title' => 'P-01 • Rolls-Royce Phantom (B 7 A)', 'desc' => 'Servis Berkala 20.000 KM & Ganti Oli Mesin Sintetik', 'badge' => 'Dalam Pengerjaan'],
                    ['title' => 'Antrean Berikutnya • Porsche 911 GT3', 'desc' => 'Pengecekan Sistem Pengereman & Spooring', 'badge' => 'Menunggu Pit'],
                ],
                'pit_ready' => 0,
                'table_title' => 'Pit Workshop',
                'table_rows' => $pitWorkshopRows,
            ],

            'customer' => [
                'badge' => 'Portal Pelanggan WillGarage',
                'greeting' => 'Welcome Back Again, Burhanudin',
                'subtitle' => 'Kendaraan Rolls-Royce Phantom kamu sedang dikerjakan di Pit P-01',
                'actions' => [
                    ['label' => 'Booking Service', 'icon' => 'calendar', 'url' => '#booking-service'],
                ],
                'stats' => [
                    ['label' => 'Kendaraan Saya', 'value' => '2', 'icon' => 'car', 'is_currency' => false],
                    ['label' => 'Booking Aktif', 'value' => '1', 'icon' => 'calendar', 'is_currency' => false],
                    ['label' => 'Riwayat Servis', 'value' => '6', 'icon' => null, 'is_currency' => false],
                    ['label' => 'Estimasi Biaya Aktif', 'value' => 'Rp 3.500.000', 'icon' => null, 'is_currency' => true],
                ],
                'middle_type' => 'operational_list',
                'middle_title' => 'Progres Servis Kendaraan Kamu',
                'operational_items' => [
                    ['title' => 'Rolls-Royce Phantom (B 7 A)', 'desc' => 'Ditangani oleh Mekanik Bilal Ibrahim di Pit P-01', 'badge' => 'Dalam Pengerjaan'],
                    ['title' => 'Estimasi Selesai Pengerjaan', 'desc' => 'Hari ini pukul 15.30 WIB • Notifikasi otomatis saat selesai', 'badge' => 'On Schedule'],
                ],
                'pit_ready' => 0,
                'table_title' => 'Status Pengerjaan Kendaraan',
                'table_rows' => [
                    $pitWorkshopRows[0],
                ],
            ],

            default => [
                'badge' => 'Overview Bengkel Hari Ini',
                'greeting' => 'Welcome Back Again, Wildan',
                'subtitle' => 'Ada 8 antrean service menunggu pengerjaan',
                'actions' => [
                    ['label' => 'Transaksi Baru', 'icon' => 'plus', 'url' => '#transaksi-baru'],
                    ['label' => 'Booking Service', 'icon' => 'calendar', 'url' => '#booking-service'],
                ],
                'stats' => [
                    ['label' => 'Total Kendaraan', 'value' => '384', 'icon' => 'car', 'is_currency' => false],
                    ['label' => 'Booking Hari Ini', 'value' => '17', 'icon' => 'calendar', 'is_currency' => false],
                    ['label' => 'Transaksi Hari Ini', 'value' => '7', 'icon' => null, 'is_currency' => false],
                    ['label' => 'Pendapatan Bulan ini', 'value' => 'Rp 45.000.000', 'icon' => null, 'is_currency' => true],
                ],
                'middle_type' => 'revenue_chart',
                'middle_title' => 'Grafik Pendapatan Mingguan',
                'chart_bars' => $weeklyRevenueChart,
                'pit_ready' => 0,
                'table_title' => 'Pit Workshop',
                'table_rows' => $pitWorkshopRows,
            ],
        };
    }
}
