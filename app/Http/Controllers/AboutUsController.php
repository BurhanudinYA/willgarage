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
                'role' => 'Backend',
                'github' => 'https://github.com/',
            ],
            [
                'name' => 'Burhanudin Yusuf Athallah',
                'nim' => '2450081014',
                'role' => 'Frontend',
                'github' => 'https://github.com/BurhanudinYA',
            ],
            [
                'name' => 'Muhamad Wildan',
                'nim' => '2450081018',
                'role' => 'Backend',
                'github' => 'https://github.com/',
            ],
            [
                'name' => 'Novelia Zahra Nudhar Hasan',
                'nim' => '2450081019',
                'role' => 'Backend',
                'github' => 'https://github.com/',
            ],
            [
                'name' => 'Fitian Abdurahman Assilmi',
                'nim' => '2450081034',
                'role' => 'Frontend',
                'github' => 'https://github.com/',
            ],
        ];

        return view('about-us.index', compact('developers'));
    }
}