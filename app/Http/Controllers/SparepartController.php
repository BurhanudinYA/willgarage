<?php

namespace App\Http\Controllers;

use App\Http\Requests\Sparepart\RestockSparepartRequest;
use App\Http\Requests\Sparepart\StoreSparepartRequest;
use App\Models\Sparepart;
use App\Services\SparepartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class SparepartController extends Controller {
    public function __construct(
        private readonly SparepartService $sparepartService
    ) {
    }

    public function index(Request $request): View {
        $activeRole = Auth::check()
            ? Auth::user()->role
            : $request->query('role', 'admin');

        $spareparts = $this->sparepartService->getAllSpareparts();

        return view('spareparts.spareparts', [
            'activeRole' => $activeRole,
            'spareparts' => $spareparts,
        ]);
    }

    public function store(StoreSparepartRequest $request): RedirectResponse {
        try {
            $this->sparepartService->createSparepart($request->validated());

            return redirect()
                ->route('spareparts.index')
                ->with('success', 'Item sparepart berhasil ditambahkan.');
        } catch (Throwable $e) {
            Log::error('Gagal menambahkan sparepart: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan sparepart: ' . $e->getMessage());
        }
    }

    public function restock(RestockSparepartRequest $request, Sparepart $sparepart): RedirectResponse {
        try {
            $validated = $request->validated();

            $this->sparepartService->restockSparepart(
                $sparepart,
                (int) $validated['quantity'],
                $validated['description'] ?? null
            );

            return redirect()
                ->route('spareparts.index')
                ->with('success', "Stok {$sparepart->part_name} berhasil ditambahkan (+{$validated['quantity']} unit).");
        } catch (Throwable $e) {
            Log::error('Gagal melakukan restock sparepart: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat melakukan restock: ' . $e->getMessage());
        }
    }

    public function destroy(Sparepart $sparepart): RedirectResponse
    {
        try {
            $partName = $sparepart->part_name;
            $this->sparepartService->deleteSparepart($sparepart);

            return redirect()
                ->route('spareparts.index')
                ->with('success', "Sparepart {$partName} berhasil dihapus.");
        } catch (Throwable $e) {
            Log::error('Gagal menghapus sparepart: ' . $e->getMessage());

            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }
}
