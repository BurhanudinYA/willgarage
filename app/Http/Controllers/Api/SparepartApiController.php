<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SparepartApiController extends Controller {
    private function formatSparepart(Sparepart $sparepart): array {
        return [
            'sparepart_id' => $sparepart->sparepart_id,
            'part_code'      => $sparepart->part_code,
            'part_name'      => $sparepart->part_name,
            'category_label' => $sparepart->category_label,
            'stock'          => $sparepart->stock,
            'is_low_stock'   => $sparepart->is_low_stock,
            'purchase_price' => (float) $sparepart->purchase_price,
            'selling_price'  => (float) $sparepart->selling_price,
            'created_at'     => $sparepart->created_at,
            'updated_at'     => $sparepart->updated_at,
        ];
    }

    public function index(Request $request): JsonResponse {
        $query = Sparepart::query()->latest('sparepart_id');

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('part_code', 'like', "%{$search}%")
                  ->orWhere('part_name', 'like', "%{$search}%");
            });
        }
        $spareparts = $query->get()->map(fn ($item) => $this->formatSparepart($item));

        return response()->json([
            'success' => true,
            'message' => 'Data sparepart berhasil diambil',
            'data'    => $spareparts,
        ], 200);
    }

    public function store(Request $request): JsonResponse {
        $validated = $request->validate([
            'part_code'      => 'required|string|max:50|unique:spareparts,part_code',
            'part_name'      => 'required|string|max:100',
            'stock'          => 'required|integer|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price'  => 'required|numeric|min:0',
        ]);

        $sparepart = Sparepart::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Sparepart berhasil ditambahkan.',
            'data'    => $this->formatSparepart($sparepart),
        ], 201);
    }

    public function show(Sparepart $sparepart): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => 'Detail sparepart berhasil diambil.',
            'data'    => $this->formatSparepart($sparepart),
        ], 200);
    }

    public function update(Request $request, Sparepart $sparepart): JsonResponse
    {
        $validated = $request->validate([
            'part_code' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('spareparts', 'part_code')->ignore($sparepart->sparepart_id, 'sparepart_id'),
            ],
            'part_name'      => 'sometimes|required|string|max:100',
            'stock'          => 'sometimes|required|integer|min:0',
            'purchase_price' => 'sometimes|required|numeric|min:0',
            'selling_price'  => 'sometimes|required|numeric|min:0',
        ]);

        $sparepart->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Sparepart berhasil diperbarui.',
            'data'    => $this->formatSparepart($sparepart),
        ], 200);
    }

    public function destroy(Sparepart $sparepart): JsonResponse {
        $sparepart->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sparepart berhasil dihapus.',
        ], 200);
    }
}
