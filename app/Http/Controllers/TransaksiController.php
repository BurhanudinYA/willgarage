<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class TransaksiController extends Controller
{
    private function resolveTransactionPk(): string
    {
        if (!Schema::hasTable('transactions')) {
            return 'id';
        }

        if (Schema::hasColumn('transactions', 'transaction_id')) {
            return 'transaction_id';
        }

        return Schema::hasColumn('transactions', 'id') ? 'id' : 'transaction_id';
    }

    public function index(Request $request)
    {
        $transactions = collect();
        $pk = $this->resolveTransactionPk();

        try {
            if (Schema::hasTable('transactions')) {
                $query = DB::table('transactions');

                if ($request->filled('search') && Schema::hasColumn('transactions', 'invoice_number')) {
                    $keyword = trim((string) $request->input('search'));
                    $query->where('invoice_number', 'like', '%' . $keyword . '%');
                }

                if ($request->filled('payment_method') && Schema::hasColumn('transactions', 'payment_method')) {
                    $query->where('payment_method', strtoupper((string) $request->input('payment_method')));
                }

                if (Schema::hasColumn('transactions', $pk)) {
                    $query->orderByDesc($pk);
                }

                $transactions = $query->get();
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
        $paymentMethod = strtoupper((string) $validated['payment_method']);
        $paidAmount    = isset($validated['paid_amount']) ? (float) $validated['paid_amount'] : $grandTotal;

        try {
            if (Schema::hasTable('transactions')) {
                $payload = [];

                if (Schema::hasColumn('transactions', 'invoice_number')) {
                    $payload['invoice_number'] = $invoiceNumber;
                }
                if (Schema::hasColumn('transactions', 'appointment_id') && isset($validated['appointment_id'])) {
                    $payload['appointment_id'] = (int) $validated['appointment_id'];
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
                    $payload['paid_amount'] = $paidAmount;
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

    public function export(Request $request)
    {
        $pk = $this->resolveTransactionPk();
        $rows = collect();

        try {
            if (Schema::hasTable('transactions')) {
                $query = DB::table('transactions');

                if ($request->filled('search') && Schema::hasColumn('transactions', 'invoice_number')) {
                    $keyword = trim((string) $request->input('search'));
                    $query->where('invoice_number', 'like', '%' . $keyword . '%');
                }

                if ($request->filled('payment_method') && Schema::hasColumn('transactions', 'payment_method')) {
                    $query->where('payment_method', strtoupper((string) $request->input('payment_method')));
                }

                if (Schema::hasColumn('transactions', $pk)) {
                    $query->orderByDesc($pk);
                }

                $rows = $query->get();
            }
        } catch (Throwable $e) {
            return redirect()
                ->route('transaksi.index')
                ->with('error', 'Gagal mengunduh rekap transaksi: ' . $e->getMessage());
        }

        $fileName = 'rekap-transaksi-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows, $pk) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'No. Invoice', 'Metode Pembayaran', 'Subtotal', 'Pajak', 'Total Bayar', 'Status', 'Tanggal']);

            foreach ($rows as $row) {
                $arr = (array) $row;
                fputcsv($handle, [
                    $arr[$pk] ?? $arr['id'] ?? '',
                    $arr['invoice_number'] ?? '',
                    $arr['payment_method'] ?? '',
                    $arr['total_amount'] ?? 0,
                    $arr['tax'] ?? 0,
                    $arr['grand_total'] ?? $arr['paid_amount'] ?? 0,
                    $arr['payment_status'] ?? '',
                    $arr['created_at'] ?? '',
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function restock(Request $request, $id)
    {
        $pk = $this->resolveTransactionPk();

        try {
            if (!Schema::hasTable('transactions')) {
                return redirect()
                    ->route('transaksi.index')
                    ->with('error', 'Tabel transaksi belum tersedia.');
            }

            $trx = DB::table('transactions')->where($pk, $id)->first();

            if (!$trx) {
                return redirect()
                    ->route('transaksi.index')
                    ->with('error', 'Data transaksi tidak ditemukan.');
            }

            DB::transaction(function () use ($pk, $id, $trx) {
                $updatePayload = [];

                if (Schema::hasColumn('transactions', 'restocked_at')) {
                    $updatePayload['restocked_at'] = now();
                } elseif (Schema::hasColumn('transactions', 'payment_status')) {
                    $updatePayload['payment_status'] = 'RESTOCKED';
                }

                if (Schema::hasColumn('transactions', 'updated_at')) {
                    $updatePayload['updated_at'] = now();
                }

                if (!empty($updatePayload)) {
                    DB::table('transactions')
                        ->where($pk, $id)
                        ->update($updatePayload);
                }

                // Jika ada tabel detail item & tabel item/produk, sinkronkan stok di sini sesuai struktur tabel kamu
                $invoiceLabel = ((array) $trx)['invoice_number'] ?? ('#' . $id);
                session()->flash('restocked_invoice', $invoiceLabel);
            });

            $invoiceLabel = session('restocked_invoice', '#' . $id);

            return redirect()
                ->route('transaksi.index')
                ->with('success', "Aksi restock untuk transaksi {$invoiceLabel} berhasil diproses.");
        } catch (Throwable $e) {
            return redirect()
                ->route('transaksi.index')
                ->with('error', 'Gagal memproses restock transaksi: ' . $e->getMessage());
        }
    }
}