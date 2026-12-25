<?php

namespace App\Services;

use App\Models\Sparepart;
use App\Models\StockLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SparepartService {
    public function getAllSpareparts(): Collection {
        return Sparepart::query()
            ->orderBy('sparepart_id', 'asc')
            ->get();
    }

    public function createSparepart(array $data): Sparepart {
        return DB::transaction(function () use ($data) {
            $sparepart = Sparepart::create([
                'part_code' => strtoupper(trim($data['part_code'])),
                'part_name' => trim($data['part_name']),
                'purchase_price' => $data['purchase_price'],
                'selling_price' => $data['selling_price'],
                'stock' => (int) $data['stock'],
            ]);

            if ($sparepart->stock > 0) {
                $userId = $this->resolveUserId();

                StockLog::create([
                    'sparepart_id' => $sparepart->sparepart_id,
                    'user_id' => $userId,
                    'type' => StockLog::TYPE_IN,
                    'quantity' => $sparepart->stock,
                    'description' => 'Stok awal saat penambahan sparepart baru',
                    'created_at' => now(),
                ]);
            }

            return $sparepart;
        });
    }

    public function restockSparepart(Sparepart $sparepart, int $quantity, ?string $description = null): Sparepart {
        return DB::transaction(function () use ($sparepart, $quantity, $description) {
            $userId = $this->resolveUserId();

            $sparepart->increment('stock', $quantity);

            StockLog::create([
                'sparepart_id' => $sparepart->sparepart_id,
                'user_id' => $userId,
                'type' => StockLog::TYPE_IN,
                'quantity' => $quantity,
                'description'=> $description ?: 'Restock sparepart',
                'created_at' => now(),
            ]);

            return $sparepart->fresh();
        });
    }

    private function resolveUserId(): int {
        if (Auth::check()) {
            return (int) Auth::id();
        }

        $fallbackUser = User::query()->value('user_id');

        if(! $fallbackUser) {
            throw new RuntimeException('Data user tidak ditemukan untuk mencatat log stok. Silahkan login atau jalankan seeder user.');
        }

        return (int) $fallbackUser;
    }

    public function deleteSparepart(Sparepart $sparepart): void {
        if ($sparepart->serviceDetails()->exists()) {
            throw new RuntimeException(
                "Sparepart {$sparepart->part_name} tidak dapat dihapus karena sudah tercatat dalam riwayat servis."
            );
        }

        DB::transaction(function () use ($sparepart) {
            $sparepart->delete();
        });
    }
}
