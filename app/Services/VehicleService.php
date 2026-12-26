<?php

namespace App\Services;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as ConcreteLengthAwarePaginator;

class VehicleService
{
    public function listForUser(User $user, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        if ($user->getKey() === null) {
            return new ConcreteLengthAwarePaginator([], 0, $perPage);
        }

        $query = Vehicle::query()
            ->with('user')
            ->where('user_id', $user->getKey())
            ->latest('vehicle_id');

        if (!empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('license_plate', 'like', "%{$search}%")
                    ->orWhere('brand_and_model', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['vehicle_type'])) {
            $query->where('vehicle_type', trim((string) $filters['vehicle_type']));
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function createForUser(User $user, array $data): Vehicle
    {
        return Vehicle::create([
            'user_id' => $user->getKey(),
            'license_plate' => strtoupper(trim($data['license_plate'])),
            'vehicle_type' => trim($data['vehicle_type']),
            'brand_and_model' => trim($data['brand_and_model']),
            'year' => (int) $data['year'],
        ]);
    }

    public function update(Vehicle $vehicle, array $data): Vehicle
    {
        $vehicle->update([
            'license_plate' => strtoupper(trim($data['license_plate'])),
            'vehicle_type' => trim($data['vehicle_type']),
            'brand_and_model' => trim($data['brand_and_model']),
            'year' => (int) $data['year'],
        ]);

        if (array_key_exists('phone', $data) && $vehicle->user) {
            $vehicle->user->update([
                'phone' => $data['phone'] !== '' ? trim((string) $data['phone']) : null,
            ]);
        }

        $vehicle->refresh();
        $vehicle->load('user');

        return $vehicle;
    }

    public function delete(Vehicle $vehicle): void
    {
        $vehicle->delete();
    }
}