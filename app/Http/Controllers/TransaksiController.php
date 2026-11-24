<?php

namespace App\Http\Controllers;

use App\Models\ServiceAppointment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    // transaksi
    public function index()
    {
        try {
            // Ambil appointment jika sudah ada di DB; jika kosong, pakai data dummy sementara untuk UI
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

            $transactions = Transaction::with(['appointment', 'cashier'])
                ->latest('created_at')
                ->limit(10)
                ->get();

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
            $transactions = collect();
            $nextInvoice = 'TRX-' . now()->format('Ymd') . '-001';
        }

        return view('transaksi.transaksi', compact('appointments', 'transactions', 'nextInvoice'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_number' => ['required', 'string', 'max:50'],
            'appointment_id' => ['required', 'integer'],
            'total_amount'   => ['required', 'numeric', 'min:0'],
            'tax'            => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:Cash,Transfer,QRIS'],
            'paid_amount'    => ['required', 'numeric', 'min:0'],
        ]);

        $totalAmount = (float) $validated['total_amount'];
        $tax = (float) ($validated['tax'] ?? 0);
        $grandTotal = $totalAmount + $tax;
        $paidAmount = (float) $validated['paid_amount'];

        if ($paidAmount < $grandTotal) {
            return back()
                ->withInput()
                ->withErrors(['paid_amount' => 'Nominal pembayaran kurang dari grand total.']);
        }

        $cashierId = Auth::id() ?? 1;

        try {
            DB::transaction(function () use ($validated, $cashierId, $totalAmount, $tax, $grandTotal) {
                Transaction::create([
                    'invoice_number' => $validated['invoice_number'],
                    'appointment_id' => $validated['appointment_id'],
                    'cashier_id'     => $cashierId,
                    'total_amount'   => $totalAmount,
                    'tax'            => $tax,
                    'grand_total'    => $grandTotal,
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => 'Lunas',
                ]);
            });

            return redirect()
                ->route('transaksi.index')
                ->with('success', 'Transaksi ' . $validated['invoice_number'] . ' berhasil disimpan.');
        } catch (\Throwable $e) {
            // Jika FK appointment_id atau cashier_id belum ada di DB saat uji UI, beri info yang jelas
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan ke DB (cek data appointment_id/cashier_id atau migrasi): ' . $e->getMessage());
        }
    }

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