<?php

namespace App\Services;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class VehicleService
{
    public function listForUser(User $user, int $perPage = 10): LengthAwarePaginator
    {
        $query = Vehicle::query()
            ->with('user')
            ->latest('vehicle_id');

        if ($user->getKey() !== null) {
            $query->where('user_id', $user->getKey());
        }

        return $query->paginate($perPage);
    }

    public function createForUser(User $user, array $data): Vehicle
    {
        return Vehicle::create([
            'user_id' => $user->getKey(),
            'license_plate' => strtoupper(trim($data['license_plate'])),
            'vehicle_type' => $data['vehicle_type'],
            'brand_and_model' => trim($data['brand_and_model']),
            'year' => (int) $data['year'],
        ]);
    }

    public function update(Vehicle $vehicle, array $data): Vehicle
    {
        $vehicle->update([
            'license_plate' => strtoupper(trim($data['license_plate'])),
            'vehicle_type' => $data['vehicle_type'],
            'brand_and_model' => trim($data['brand_and_model']),
            'year' => (int) $data['year'],
        ]);

        return $vehicle->fresh();
    }

    public function delete(Vehicle $vehicle): void
    {
        $vehicle->delete();
    }
}