<?php

namespace App\Http\Controllers;

use App\Models\ServiceAppointment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KasirController extends Controller
{
    public function kasir()
    {
        $catalogItems = $this->getCatalogItems();
        $customers = $this->getCustomerOptions();
        $nextInvoice = $this->generateNextInvoiceNumber();

        return view('kasir.kasir', compact('catalogItems', 'customers', 'nextInvoice'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_number' => ['required', 'string', 'max:50', 'unique:transactions,invoice_number'],
            'appointment_id' => ['required', 'integer', 'exists:service_appointments,appointment_id'],
            'payment_method' => ['required', 'in:Cash,Transfer,QRIS'],
            'total_amount'   => ['nullable', 'numeric', 'min:0'],
            'tax'            => ['nullable', 'numeric', 'min:0'],
            'paid_amount'    => ['nullable', 'numeric', 'min:0'],
            'items_json'     => ['nullable', 'string'],
            'items'          => ['nullable', 'array'],
        ]);

        $cartItems = $this->parseCartItems($request);

        if (empty($cartItems)) {
            return back()
                ->withInput()
                ->with('error', 'Keranjang belanja masih kosong. Pilih minimal satu layanan atau sparepart.');
        }

        $calculatedSubtotal = 0;
        foreach ($cartItems as $item) {
            $qty = max(1, (int) ($item['qty'] ?? 1));
            $price = max(0, (float) ($item['price'] ?? 0));
            $calculatedSubtotal += ($qty * $price);
        }

        if ($calculatedSubtotal <= 0) {
            return back()
                ->withInput()
                ->with('error', 'Total item transaksi tidak valid.');
        }

        $calculatedTax = round($calculatedSubtotal * 0.11, 2);
        $calculatedGrandTotal = round($calculatedSubtotal + $calculatedTax, 2);

        $cashierId = Auth::id()
            ?? (Schema::hasTable('users') ? DB::table('users')->value('user_id') : null);

        if (!$cashierId) {
            return back()
                ->withInput()
                ->with('error', 'Data kasir (`cashier_id`) tidak ditemukan.');
        }

        try {
            $transaction = DB::transaction(function () use (
                $validated,
                $cartItems,
                $cashierId,
                $calculatedSubtotal,
                $calculatedTax,
                $calculatedGrandTotal
            ) {
                $trx = Transaction::create([
                    'invoice_number' => $validated['invoice_number'],
                    'appointment_id' => (int) $validated['appointment_id'],
                    'cashier_id'     => (int) $cashierId,
                    'total_amount'   => $calculatedSubtotal,
                    'tax'            => $calculatedTax,
                    'grand_total'    => $calculatedGrandTotal,
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => 'Lunas',
                ]);

                // Simpan detail item bila tabel detail transaksi tersedia di database
                foreach (['transaction_details', 'transaction_items'] as $detailTable) {
                    if (Schema::hasTable($detailTable)) {
                        foreach ($cartItems as $item) {
                            $qty = max(1, (int) ($item['qty'] ?? 1));
                            $price = max(0, (float) ($item['price'] ?? 0));

                            $row = [
                                'transaction_id' => $trx->getKey(),
                                'qty'            => $qty,
                                'price'          => $price,
                                'subtotal'       => round($qty * $price, 2),
                            ];

                            if (Schema::hasColumn($detailTable, 'item_name')) {
                                $row['item_name'] = $item['name'] ?? 'Item';
                            } elseif (Schema::hasColumn($detailTable, 'name')) {
                                $row['name'] = $item['name'] ?? 'Item';
                            }

                            DB::table($detailTable)->insert($row);
                        }
                        break;
                    }
                }

                // Update status jadwal servis jika kolom status ada
                if (Schema::hasTable('service_appointments') && Schema::hasColumn('service_appointments', 'status')) {
                    DB::table('service_appointments')
                        ->where('appointment_id', (int) $validated['appointment_id'])
                        ->update(['status' => 'Selesai']);
                }

                return $trx;
            });

            return back()->with(
                'success',
                "Transaksi {$transaction->invoice_number} berhasil disimpan. Total Bayar: Rp " . number_format($calculatedGrandTotal, 0, ',', '.')
            );
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage());
        }
    }

    private function parseCartItems(Request $request): array
    {
        if ($request->filled('items_json')) {
            $decoded = json_decode($request->input('items_json'), true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        if (is_array($request->input('items'))) {
            return $request->input('items');
        }

        return [
            [
                'id' => 1,
                'name' => 'Paket Ganti Oli Platinum',
                'qty' => 1,
                'price' => 450000,
            ],
        ];
    }

    private function getCatalogItems(): array
    {
        $fallback = [
            [
                'id' => 1,
                'name' => 'Paket ganti oli platinum',
                'type' => 'Service',
                'category' => 'paket_servis',
                'desc' => 'Oli Synthetic 4L + Filter + Checkup',
                'price' => 450000,
            ],
            [
                'id' => 2,
                'name' => 'Kampas Rem Depan Avanza',
                'type' => 'Service',
                'category' => 'sparepart',
                'desc' => 'Carbon Clean + Scan Diagnostik',
                'price' => 550000,
            ],
            [
                'id' => 3,
                'name' => 'Servis Berkala & Tune Up',
                'type' => 'Service',
                'category' => 'paket_servis',
                'desc' => 'Pembersihan Throttle Body + Busi + Cek Rem',
                'price' => 350000,
            ],
            [
                'id' => 4,
                'name' => 'Oli Mesin MPX 1 0.8L',
                'type' => 'Sparepart',
                'category' => 'sparepart',
                'desc' => 'Oli pelumas mesin motor 4-tak',
                'price' => 55000,
            ],
        ];

        try {
            $items = collect();

            if (class_exists(\App\Models\Service::class) && Schema::hasTable('services')) {
                $services = \App\Models\Service::query()->get();
                foreach ($services as $svc) {
                    $items->push([
                        'id' => $svc->id,
                        'name' => $svc->name ?? $svc->nama_layanan ?? 'Layanan Service',
                        'type' => 'Service',
                        'category' => 'paket_servis',
                        'desc' => $svc->description ?? $svc->deskripsi ?? 'Layanan bengkel Will Garage',
                        'price' => (float) ($svc->price ?? $svc->harga ?? 0),
                    ]);
                }
            }

            if (class_exists(\App\Models\Sparepart::class) && Schema::hasTable('spareparts')) {
                $spareparts = \App\Models\Sparepart::query()->get();
                foreach ($spareparts as $part) {
                    $items->push([
                        'id' => 'part-' . $part->id,
                        'name' => $part->name ?? $part->nama_sparepart ?? 'Sparepart',
                        'type' => 'Sparepart',
                        'category' => 'sparepart',
                        'desc' => $part->description ?? $part->deskripsi ?? ('Stok: ' . ($part->stock ?? $part->stok ?? 0)),
                        'price' => (float) ($part->price ?? $part->harga ?? 0),
                    ]);
                }
            }

            return $items->isNotEmpty() ? $items->values()->all() : $fallback;
        } catch (\Throwable $e) {
            return $fallback;
        }
    }

    private function getCustomerOptions(): array
    {
        $fallback = [
            ['id' => 1, 'label' => 'B 1234 SKD - Burhan (Avanza)'],
            ['id' => 2, 'label' => 'D 4321 KLM - Budi Santoso (Vario 125)'],
            ['id' => 3, 'label' => 'D 8890 ABC - Rina Wijaya (Avanza)'],
        ];

        try {
            /** @var Collection $appointments */
            $appointments = ServiceAppointment::with(['vehicle', 'details'])->latest()->get();

            if ($appointments->isEmpty()) {
                return $fallback;
            }

            return $appointments->map(function ($apt) {
                $plat = $apt->vehicle->license_plate ?? $apt->vehicle->plat_nomor ?? '';
                $model = $apt->vehicle->model ?? $apt->vehicle->nama_kendaraan ?? '';
                $owner = $apt->customer_name ?? ($apt->vehicle->owner_name ?? 'Pelanggan');

                $vehicleInfo = trim($model . ($plat ? " - {$plat}" : ''));
                $label = $vehicleInfo ? "{$owner} ({$vehicleInfo})" : $owner;

                $appointmentId = $apt->appointment_id ?? $apt->id;

                return [
                    'id' => $appointmentId,
                    'label' => $label,
                ];
            })->values()->all();
        } catch (\Throwable $e) {
            return $fallback;
        }
    }

    private function generateNextInvoiceNumber(): string
    {
        $prefix = 'TRX-' . now()->format('Ymd') . '-';

        try {
            $lastTrx = Transaction::query()
                ->where('invoice_number', 'like', $prefix . '%')
                ->orderByDesc('invoice_number')
                ->first();

            $nextSeq = 1;
            if ($lastTrx && preg_match('/(\d+)$/', (string) $lastTrx->invoice_number, $matches)) {
                $nextSeq = ((int) $matches[1]) + 1;
            }

            return $prefix . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);
        } catch (\Throwable $e) {
            return $prefix . '001';
        }
    }
}