<?php

namespace App\Http\Controllers;

use App\Models\ServiceAppointment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function kasir()
    {
        try {
            $appointments = ServiceAppointment::with(['vehicle', 'details'])->latest()->get();

            if ($appointments->isEmpty()) {
                $appointments = collect([
                    (object) [
                        'appointment_id' => 1,
                        'customer_name'  => 'Budi Santoso',
                        'vehicle_label'  => 'Honda Vario 125 - D 4321 KLM',
                        'total_amount'   => 100000,
                        'items'          => [
                            ['name' => 'Servis Ringan Motor', 'qty' => 1, 'price' => 45000],
                            ['name' => 'Oli Mesin MPX 1 0.8L', 'qty' => 1, 'price' => 55000],
                        ],
                    ],
                    (object) [
                        'appointment_id' => 2,
                        'customer_name'  => 'Rina Wijaya',
                        'vehicle_label'  => 'Toyota Avanza - D 8890 ABC',
                        'total_amount'   => 350000,
                        'items'          => [
                            ['name' => 'Tune Up & Ganti Filter Oli', 'qty' => 1, 'price' => 350000],
                        ],
                    ],
                ]);
            }

            $nextInvoice = 'TRX-' . now()->format('Ymd') . '-' . str_pad((Transaction::count() + 1), 3, '0', STR_PAD_LEFT);
        } catch (\Throwable $e) {
            $appointments = collect([
                (object) [
                    'appointment_id' => 1,
                    'customer_name'  => 'Budi Santoso',
                    'vehicle_label'  => 'Honda Vario 125 - D 4321 KLM',
                    'total_amount'   => 100000,
                    'items'          => [
                        ['name' => 'Servis Ringan Motor', 'qty' => 1, 'price' => 45000],
                        ['name' => 'Oli Mesin MPX 1 0.8L', 'qty' => 1, 'price' => 55000],
                    ],
                ],
                (object) [
                    'appointment_id' => 2,
                    'customer_name'  => 'Rina Wijaya',
                    'vehicle_label'  => 'Toyota Avanza - D 8890 ABC',
                    'total_amount'   => 350000,
                    'items'          => [
                        ['name' => 'Tune Up & Ganti Filter Oli', 'qty' => 1, 'price' => 350000],
                    ],
                ],
            ]);
            $nextInvoice = 'TRX-' . now()->format('Ymd') . '-001';
        }

        return view('kasir.kasir', compact('appointments', 'nextInvoice'));
    }
}