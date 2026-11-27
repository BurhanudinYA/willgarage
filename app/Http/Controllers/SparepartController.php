<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class SparepartController extends Controller {
    public function index(Request $request): View {
        $activeRole = $request->query('role', 'admin');

        $spareparts = [
            (object) [
                'sparepart_id' => 1,
                'part_code' => 'OIL-MTL-1L',
                'part_name' => 'Oli Motul 7100 Syn 1L',
                'category_label' => 'Oli & Pelumas',
                'selling_price' => 250000,
                'stock' => 30,
                'is_low_stock' => false,
            ],
            (object) [
                'sparepart_id' => 2,
                'part_code' => 'BBK-YMH-1',
                'part_name' => 'Kampas Rem Yamaha',
                'category_label' => 'Brake System',
                'selling_price' => 45000,
                'stock' => 5,
                'is_low_stock' => true,
            ],
            (object) [
                'sparepart_id' => 3,
                'part_code' => 'SUS-ABF-1',
                'part_name' => 'Coilover Ohlins',
                'category_label' => 'Suspension',
                'selling_price' => 10000000,
                'stock' => 10,
                'is_low_stock' => false,
            ],
            (object) [
                'sparepart_id' => 4,
                'part_code' => 'TYR-PRL-1',
                'part_name' => 'Pirelli P Zero',
                'category_label' => 'Ban',
                'selling_price' => 4000000,
                'stock' => 46,
                'is_low_stock' => false,
            ],
        ];

        return view('spareparts.spareparts', [
            'activeRole' => $activeRole,
            'spareparts' => $spareparts,
        ]);
    }
}
