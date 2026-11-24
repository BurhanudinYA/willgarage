<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class TransaksiController extends Controller
{
    public function index()
    {
        $transactions = collect();

        try {
            if (Schema::hasTable('transactions')) {
                $transactions = DB::table('transactions')
                    ->orderByDesc('id')
                    ->get();
            }
        } catch (Throwable $e) {
            $transactions = collect();
        }

        return view('transaksi.transaksi', [
            'transactions' => $transactions,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_number' => ['nullable', 'string', 'max:100'],
            'appointment_id' => ['nullable', 'integer'],
            'total_amount'   => ['nullable', 'numeric', 'min:0'],
            'tax'            => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['required', 'string', 'max:50'],
            'paid_amount'    => ['nullable', 'numeric', 'min:0'],
        ]);

        $invoiceNumber = $validated['invoice_number'] ?? ('TRX-' . date('YmdHis'));
        $totalAmount   = (float) ($validated['total_amount'] ?? 0);
        $tax           = (float) ($validated['tax'] ?? 0);
        $grandTotal    = $totalAmount + $tax;
        $paymentMethod = strtoupper($validated['payment_method']);

        try {
            if (Schema::hasTable('transactions')) {
                $payload = [];

                if (Schema::hasColumn('transactions', 'invoice_number')) {
                    $payload['invoice_number'] = $invoiceNumber;
                }
                if (Schema::hasColumn('transactions', 'appointment_id') && isset($validated['appointment_id'])) {
                    $payload['appointment_id'] = $validated['appointment_id'];
                }
                if (Schema::hasColumn('transactions', 'payment_method')) {
                    $payload['payment_method'] = $paymentMethod;
                }
                if (Schema::hasColumn('transactions', 'total_amount')) {
                    $payload['total_amount'] = $totalAmount;
                }
                if (Schema::hasColumn('transactions', 'tax')) {
                    $payload['tax'] = $tax;
                }
                if (Schema::hasColumn('transactions', 'grand_total')) {
                    $payload['grand_total'] = $grandTotal;
                }
                if (Schema::hasColumn('transactions', 'paid_amount')) {
                    $payload['paid_amount'] = (float) ($validated['paid_amount'] ?? $grandTotal);
                }
                if (Schema::hasColumn('transactions', 'payment_status')) {
                    $payload['payment_status'] = 'SUKSES';
                }
                if (Schema::hasColumn('transactions', 'created_at')) {
                    $payload['created_at'] = now();
                }
                if (Schema::hasColumn('transactions', 'updated_at')) {
                    $payload['updated_at'] = now();
                }

                if (!empty($payload)) {
                    DB::table('transactions')->insert($payload);
                }
            }

            return redirect()
                ->route('transaksi.index')
                ->with('success', "Transaksi {$invoiceNumber} berhasil disimpan.");
        } catch (Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage());
        }
    }
}