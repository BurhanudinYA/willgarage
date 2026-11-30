<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\VehicleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function __construct(
        private readonly VehicleService $vehicleService
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user() ?? new User();
        $vehicles = $this->vehicleService->listForUser($user);

        return view('vehicles.index', compact('vehicles'));
    }

    public function create(): View
    {
        return view('vehicles.create');
    }

    public function store(StoreVehicleRequest $request): RedirectResponse
    {
        $user = $request->user() ?? User::query()->first() ?? new User();

        $this->vehicleService->createForUser(
            $user,
            $request->validated()
        );

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    public function show(Request $request, Vehicle $vehicle): View
    {
        $this->authorizeVehicleAccess($request, $vehicle);

        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Request $request, Vehicle $vehicle): View
    {
        $this->authorizeVehicleAccess($request, $vehicle);

        return view('vehicles.edit', compact('vehicle'));
    }

    public function update(UpdateVehicleRequest $request, Vehicle $vehicle): RedirectResponse
    {
        $this->authorizeVehicleAccess($request, $vehicle);

        $this->vehicleService->update($vehicle, $request->validated());

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $this->authorizeVehicleAccess($request, $vehicle);

        $this->vehicleService->delete($vehicle);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Data kendaraan berhasil dihapus.');
    }

    private function authorizeVehicleAccess(Request $request, Vehicle $vehicle): void
    {
        $currentUserId = $request->user()?->getKey();

        if ($currentUserId !== null && (int) $vehicle->user_id !== (int) $currentUserId) {
            abort(403);
        }
    }
}