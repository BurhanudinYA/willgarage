<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AboutUsController extends Controller
{
    public function index(): View
    {
        $developers = [
            [
                'name' => 'Rena Noviana',
                'nim' => '2450081011',
                'role' => 'Profile, Data Kendaraan, Database',
                'github' => 'https://github.com/renan24-gif',
            ],
            [
                'name' => 'Burhanudin Yusuf Athallah',
                'nim' => '2450081014',
                'role' => 'Autentikasi, Homepage, Sparepart',
                'github' => 'https://github.com/BurhanudinYA',
            ],
            [
                'name' => 'Muhamad Wildan',
                'nim' => '2450081018',
                'role' => 'Kasir, Transaksi, Riwayat Service',
                'github' => 'https://github.com/wldn-x',
            ],
            [
                'name' => 'Novelia Zahra Nudhar Hasan',
                'nim' => '2450081019',
                'role' => 'About Us, Layanan Service',
                'github' => 'https://github.com/noveliaznhasan24-dev',
            ],
            [
                'name' => 'Fitian Abdurahman Assilmi',
                'nim' => '2450081034',
                'role' => 'User & Staff, Jadwal Service',
                'github' => 'https://github.com/Fitianaja',
            ],
        ];

        return view('about-us.index', compact('developers'));
    }
}